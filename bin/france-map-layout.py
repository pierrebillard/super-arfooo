# Super Arfooo - carte de France : place les régions d'outre-mer en une rangée sous la métropole.
#
# bin/build-france-map.py range les cinq encarts d'outre-mer en colonne, à gauche de la métropole. Ce script
# reprend ses deux fichiers (database/geo/france-regions.json et france-departments.json) et déplace les tracés :
# la métropole revient contre le bord gauche, les encarts passent en bas, centrés. À lancer après chaque
# reconstruction de la carte. Sans effet si la disposition est déjà celle-là.
#
# Usage : python bin/france-map-layout.py
import json
import re
from pathlib import Path

GEO = Path(__file__).resolve().parent.parent / "database" / "geo"
MARGE = 8.0      # marge autour de la carte
ECART = 18.0     # espace entre la métropole et la rangée, et entre deux encarts
NOMBRE = re.compile(r"(-?\d+(?:\.\d+)?) (-?\d+(?:\.\d+)?)")


def deplace(d, dx, dy):
    """Décale tous les points d'un tracé « M x y L x y ... Z » (coordonnées absolues)."""
    return NOMBRE.sub(lambda m: "%s %s" % (round(float(m.group(1)) + dx, 1), round(float(m.group(2)) + dy, 1)), d)


def etendue(traces):
    xs, ys = [], []
    for d in traces:
        for x, y in NOMBRE.findall(d):
            xs.append(float(x))
            ys.append(float(y))
    return min(xs), min(ys), max(xs), max(ys)


def bouge(zone, dx, dy):
    zone["d"] = deplace(zone["d"], dx, dy)
    zone["cx"] = round(zone["cx"] + dx, 1)
    zone["cy"] = round(zone["cy"] + dy, 1)
    if "box" in zone:
        zone["box"] = [round(zone["box"][0] + dx, 1), round(zone["box"][1] + dy, 1), zone["box"][2], zone["box"][3]]


regions = json.loads((GEO / "france-regions.json").read_text(encoding="utf-8"))
departements = json.loads((GEO / "france-departments.json").read_text(encoding="utf-8"))

metropole = [r for r in regions["regions"].values() if not r.get("inset")]
x0, y0, x1, y1 = etendue(r["d"] for r in metropole)
encarts = regions["insets"]
if encarts and min(e["y"] for e in encarts) > y1:
    raise SystemExit("Disposition déjà en place : rien à faire.")

# 1. La métropole contre la marge de gauche et du haut
dx_m, dy_m = MARGE - x0, MARGE - y0
largeur = (x1 - x0) + 2 * MARGE
bas = (y1 - y0) + MARGE

# 2. Les encarts en rangée, centrés sous la métropole
cote = encarts[0]["w"]
rangee = len(encarts) * cote + (len(encarts) - 1) * ECART
largeur = max(largeur, rangee + 2 * MARGE)
depart = (largeur - rangee) / 2
deltas = {}
for i, e in enumerate(encarts):
    nx, ny = depart + i * (cote + ECART), bas + ECART
    deltas[e["code"]] = (nx - e["x"], ny - e["y"])
    e["x"], e["y"] = round(nx, 1), round(ny, 1)

for code, r in regions["regions"].items():
    dx, dy = deltas[code] if r.get("inset") else (dx_m, dy_m)
    bouge(r, dx, dy)
for d in departements["departments"].values():
    dx, dy = deltas[d["region"]] if d.get("inset") else (dx_m, dy_m)
    bouge(d, dx, dy)

regions["width"] = round(largeur, 1)
regions["height"] = round(bas + ECART + cote + MARGE, 1)

for nom, donnees in (("france-regions.json", regions), ("france-departments.json", departements)):
    (GEO / nom).write_text(json.dumps(donnees, ensure_ascii=False, separators=(",", ":")), encoding="utf-8", newline="\n")
print("Carte : %s x %s, %d encarts sous la métropole." % (regions["width"], regions["height"], len(encarts)))
