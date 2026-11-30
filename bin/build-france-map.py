"""Fabrique les tracés de la carte de France de Super Arfooo (régions et départements, outre-mer en encarts).
Source : contours IGN Admin Express (Licence Ouverte), convertis en GeoJSON par le projet france-geojson.
Usage : python -I bin/build-france-map.py <dossier des geojson> database/geo
(geojson attendus : regions-avec-outre-mer.geojson et departements-avec-outre-mer.geojson du projet france-geojson)
Aucune dépendance : projection, simplification (Douglas-Peucker) et mise en page sont faites ici."""
import json
import math
import sys
from pathlib import Path

SRC = Path(sys.argv[1])
SORTIE = Path(sys.argv[2])

# Code INSEE de la région -> code de la table geo_regions de Super Arfooo
REGIONS = {
    "84": "ARA", "27": "BFC", "53": "BRE", "24": "CVL", "94": "COR", "44": "GES", "32": "HDF", "11": "IDF",
    "28": "NOR", "75": "NAQ", "76": "OCC", "52": "PDL", "93": "PAC",
    "01": "GUA", "02": "MTQ", "03": "GUF", "04": "REU", "06": "MAY",
}
OUTRE_MER = {"GUA": "971", "MTQ": "972", "GUF": "973", "REU": "974", "MAY": "976"}
# Département -> région (code de la table), d'après le Code officiel géographique
DEP_REGION = {}
for region, deps in {
    "ARA": "01 03 07 15 26 38 42 43 63 69 73 74", "BFC": "21 25 39 58 70 71 89 90", "BRE": "22 29 35 56",
    "CVL": "18 28 36 37 41 45", "COR": "2A 2B", "GES": "08 10 51 52 54 55 57 67 68 88",
    "HDF": "02 59 60 62 80", "IDF": "75 77 78 91 92 93 94 95", "NOR": "14 27 50 61 76",
    "NAQ": "16 17 19 23 24 33 40 47 64 79 86 87", "OCC": "09 11 12 30 31 32 34 46 48 65 66 81 82",
    "PDL": "44 49 53 72 85", "PAC": "04 05 06 13 83 84",
    "GUA": "971", "MTQ": "972", "GUF": "973", "REU": "974", "MAY": "976",
}.items():
    for d in deps.split():
        DEP_REGION[d] = region

LARGEUR_METRO = 520.0      # largeur de la métropole, en unités du dessin
MARGE_GAUCHE = 96.0        # colonne des encarts d'outre-mer
ENCART = 76.0              # côté d'un encart
TOLERANCE = 0.8            # simplification, en unités du dessin
AIRE_MINI = 3.0            # les îlots plus petits que cela disparaissent (sauf le plus grand anneau)


def anneaux(geometrie):
    if geometrie["type"] == "Polygon":
        return [geometrie["coordinates"][0]]
    return [poly[0] for poly in geometrie["coordinates"]]


def projette(points, lat0):
    k = math.cos(math.radians(lat0))
    return [(lon * k, -lat) for lon, lat in points]


def aire(p):
    s = 0.0
    for i in range(len(p)):
        x1, y1 = p[i]
        x2, y2 = p[(i + 1) % len(p)]
        s += x1 * y2 - x2 * y1
    return abs(s) / 2


def simplifie(p, tol):
    if len(p) < 4:
        return p
    garde = [False] * len(p)
    garde[0] = garde[-1] = True
    pile = [(0, len(p) - 1)]
    while pile:
        a, b = pile.pop()
        if b <= a + 1:
            continue
        x1, y1 = p[a]
        x2, y2 = p[b]
        dx, dy = x2 - x1, y2 - y1
        n = math.hypot(dx, dy)
        loin, ou = 0.0, -1
        for i in range(a + 1, b):
            x, y = p[i]
            d = abs(dy * (x - x1) - dx * (y - y1)) / n if n else math.hypot(x - x1, y - y1)
            if d > loin:
                loin, ou = d, i
        if loin > tol and ou > 0:
            garde[ou] = True
            pile.append((a, ou))
            pile.append((ou, b))
    return [pt for pt, g in zip(p, garde) if g]


def chemin(liste_anneaux):
    morceaux = []
    for p in liste_anneaux:
        pts = ["%s %s" % (("%.1f" % x).rstrip("0").rstrip("."), ("%.1f" % y).rstrip("0").rstrip(".")) for x, y in p]
        dedup = [pts[0]]
        for t in pts[1:]:
            if t != dedup[-1]:
                dedup.append(t)
        if len(dedup) > 3 and dedup[0] == dedup[-1]:
            dedup.pop()
        if len(dedup) >= 3:
            morceaux.append("M" + "L".join(dedup) + "Z")
    return "".join(morceaux)


def boite(liste):
    xs = [x for p in liste for x, _ in p]
    ys = [y for p in liste for _, y in p]
    return min(xs), min(ys), max(xs), max(ys)


def place(liste, b, x0, y0, echelle):
    return [[((x - b[0]) * echelle + x0, (y - b[1]) * echelle + y0) for x, y in p] for p in liste]


def nettoie(liste, zoom=1.0):
    """zoom : agrandissement prévu à l'affichage (la carte d'une région montre ses départements en grand)"""
    sortie = []
    for p in liste:
        s = simplifie(p, TOLERANCE / zoom)
        if len(s) >= 4:
            sortie.append(s)
    if not sortie:
        return []
    grand = max(sortie, key=aire)
    return [p for p in sortie if p is grand or aire(p) >= AIRE_MINI / (zoom * zoom)]


def centre(liste):
    grand = max(liste, key=aire)
    b = boite([grand])
    return round((b[0] + b[2]) / 2, 1), round((b[1] + b[3]) / 2, 1)


regions_src = json.loads((SRC / "regions-avec-outre-mer.geojson").read_text(encoding="utf-8"))["features"]
deps_src = json.loads((SRC / "departements-avec-outre-mer.geojson").read_text(encoding="utf-8"))["features"]

# Métropole : une seule projection, une seule échelle, pour les régions comme pour les départements
metro_regions = {}
for f in regions_src:
    code = REGIONS[f["properties"]["code"]]
    if code not in OUTRE_MER:
        metro_regions[code] = (f["properties"]["nom"], [projette(a, 46.5) for a in anneaux(f["geometry"])])
b_metro = boite([p for _, liste in metro_regions.values() for p in liste])
echelle = LARGEUR_METRO / (b_metro[2] - b_metro[0])
hauteur = (b_metro[3] - b_metro[1]) * echelle
X0, Y0 = MARGE_GAUCHE + 8, 8

carte = {"regions": {}, "departments": {}, "insets": []}
for code, (nom, liste) in metro_regions.items():
    trace = nettoie(place(liste, b_metro, X0, Y0, echelle))
    cx, cy = centre(trace)
    bb = boite(trace)
    carte["regions"][code] = {"name": nom, "d": chemin(trace), "cx": cx, "cy": cy,
                              "box": [round(v, 1) for v in (bb[0], bb[1], bb[2] - bb[0], bb[3] - bb[1])]}
for f in deps_src:
    code = f["properties"]["code"]
    region = DEP_REGION[code]
    if region in OUTRE_MER:
        continue
    boite_region = carte["regions"][region]["box"]
    zoom = min(8.0, 420.0 / max(boite_region[2], boite_region[3]))
    trace = nettoie(place([projette(a, 46.5) for a in anneaux(f["geometry"])], b_metro, X0, Y0, echelle), zoom)
    cx, cy = centre(trace)
    bg = boite([max(trace, key=aire)])
    # s : plus petit côté du département, pour ne pas écrire son numéro quand il ne tient pas dedans
    carte["departments"][code] = {"name": f["properties"]["nom"], "region": region, "d": chemin(trace), "cx": cx, "cy": cy,
                                  "s": round(min(bg[2] - bg[0], bg[3] - bg[1]), 1)}

# Outre-mer : un encart par territoire, chacun à sa propre échelle
ordre = ["GUA", "MTQ", "GUF", "REU", "MAY"]
pas = (hauteur - ENCART) / (len(ordre) - 1)
par_code = {REGIONS[f["properties"]["code"]]: f for f in regions_src}
for i, code in enumerate(ordre):
    f = par_code[code]
    pts = anneaux(f["geometry"])
    lat0 = sum(lat for a in pts for _, lat in a) / sum(len(a) for a in pts)
    liste = [projette(a, lat0) for a in pts]
    b = boite(liste)
    utile = ENCART - 22
    e = utile / max(b[2] - b[0], b[3] - b[1])
    ex, ey = 8.0, Y0 + i * pas
    dx = ex + (ENCART - (b[2] - b[0]) * e) / 2
    dy = ey + 6 + (utile - (b[3] - b[1]) * e) / 2
    trace = nettoie(place(liste, b, dx, dy, e))
    cx, cy = centre(trace)
    nom = f["properties"]["nom"]
    carte["regions"][code] = {"name": nom, "d": chemin(trace), "cx": cx, "cy": cy, "inset": True,
                              "box": [round(ex, 1), round(ey, 1), ENCART, ENCART]}
    carte["departments"][OUTRE_MER[code]] = {"name": nom, "region": code, "d": chemin(trace), "cx": cx, "cy": cy, "inset": True}
    carte["insets"].append({"code": code, "x": round(ex, 1), "y": round(ey, 1), "w": ENCART, "h": ENCART, "label": nom})

carte["width"] = round(X0 + LARGEUR_METRO + 8, 1)
carte["height"] = round(hauteur + 16, 1)
carte["source"] = "Contours : IGN, Admin Express (Licence Ouverte Etalab 2.0), via france-geojson"

if len(carte["regions"]) != 18 or len(carte["departments"]) != 101:
    sys.exit("ARRET : %d régions, %d départements" % (len(carte["regions"]), len(carte["departments"])))
SORTIE.mkdir(parents=True, exist_ok=True)
departements = carte.pop("departments")
(SORTIE / "france-regions.json").write_text(json.dumps(carte, ensure_ascii=False, separators=(",", ":")), encoding="utf-8", newline="\n")
(SORTIE / "france-departments.json").write_text(
    json.dumps({"departments": departements, "source": carte["source"]}, ensure_ascii=False, separators=(",", ":")),
    encoding="utf-8", newline="\n")
carte["departments"] = departements
SORTIE = SORTIE / "france-departments.json"
taille_r = sum(len(r["d"]) for r in carte["regions"].values())
taille_d = sum(len(r["d"]) for r in carte["departments"].values())
print("régions : %d, tracés %d octets ; départements : %d, tracés %d octets ; fichier %d octets ; dessin %s x %s"
      % (len(carte["regions"]), taille_r, len(carte["departments"]), taille_d, SORTIE.stat().st_size, carte["width"], carte["height"]))
