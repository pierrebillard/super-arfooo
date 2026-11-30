<?php
/**
 * Super Arfooo - Modification d'une fiche déjà publiée
 *
 * Le webmaster peut modifier sa fiche à vie. Tant que le modérateur n'a pas validé
 * la modification, la version publiée reste en ligne (pas de page qui disparaît
 * pour Google) ; les changements attendent dans pendingChanges (JSON).
 */
class SiteRevision
{
    /**
     * Enregistre les champs modifiés comme modification en attente.
     * Retourne false si rien n'a changé.
     */
    public static function capture($site, array $data, $logoFile = null, $deleteLogo = false, $quality = null)
    {
        $changes = array();
        foreach ($data as $field => $value) {
            $current = isset($site->$field) ? (string) $site->$field : '';
            $new = ($value === false || $value === null) ? '' : (string) $value;
            // Vide, NULL et 0 (colonnes numériques) sont équivalents : pas une modification
            if (empty($current) && empty($new)) {
                continue;
            }
            if ($current !== $new) {
                $changes[$field] = $value === false ? '' : $value;
            }
        }

        // Une modification déjà en attente est remplacée par la nouvelle
        $previous = self::decode($site);
        if ($previous && !empty($previous['logo']) && $previous['logo'] !== $logoFile) {
            SiteLogo::deleteFile($previous['logo']);
        }

        if (!$changes && !$logoFile && !$deleteLogo) {
            $site->pendingChanges = null;
            $site->pendingSince = null;
            $site->save();
            return false;
        }

        $site->pendingChanges = json_encode(array(
            'fields' => $changes,
            'logo' => $logoFile,
            'deleteLogo' => (bool) $deleteLogo,
            'quality' => $quality,
        ), JSON_UNESCAPED_UNICODE);
        $site->pendingSince = date('Y-m-d H:i:s');
        $site->save();
        return true;
    }

    public static function decode($site)
    {
        if (empty($site->pendingChanges)) {
            return null;
        }
        $data = json_decode($site->pendingChanges, true);
        return is_array($data) ? $data : null;
    }

    /**
     * Applique les champs en attente sur l'objet en mémoire (pour pré-remplir le
     * formulaire du webmaster avec sa dernière version), sans enregistrer.
     */
    public static function overlay($site)
    {
        $pending = self::decode($site);
        if ($pending && !empty($pending['fields'])) {
            foreach ($pending['fields'] as $field => $value) {
                $site->$field = $value;
            }
        }
        return $pending;
    }

    /** Le modérateur accepte : la modification devient la version publiée. */
    public static function approve($site)
    {
        $pending = self::decode($site);
        if (!$pending) {
            return false;
        }
        $oldCategoryId = $site->categoryId;

        foreach ((array) $pending['fields'] as $field => $value) {
            $site->$field = $value;
        }
        if (!empty($pending['logo'])) {
            SiteLogo::delete($site);
            $site->logoSrc = $pending['logo'];
        } elseif (!empty($pending['deleteLogo'])) {
            SiteLogo::delete($site);
        }
        if (!empty($pending['quality'])) {
            $site->qualityFlags = json_encode($pending['quality']);
        }

        $site->lastModifiedDate = $site->pendingSince ? $site->pendingSince : date('Y-m-d H:i:s');
        $site->verifiedDate = date('Y-m-d H:i:s');
        $site->pendingChanges = null;
        $site->pendingSince = null;
        SiretLookup::applyToSite($site);
        $site->save();

        if ($site->categoryId != $oldCategoryId) {
            Model::factoryInstance('site')->attachParents($site);
        }
        return true;
    }

    /** Le modérateur refuse : la version publiée ne change pas. */
    public static function reject($site)
    {
        $pending = self::decode($site);
        if ($pending && !empty($pending['logo'])) {
            SiteLogo::deleteFile($pending['logo']);
        }
        $site->pendingChanges = null;
        $site->pendingSince = null;
        $site->save();
        return true;
    }

    /**
     * Tableau des différences pour le modérateur : field, before, after (texte brut).
     */
    public static function diff($site)
    {
        $pending = self::decode($site);
        $rows = array();
        if (!$pending) {
            return $rows;
        }
        foreach ((array) $pending['fields'] as $field => $value) {
            $rows[] = array(
                'field' => $field,
                'before' => isset($site->$field) ? self::plain($site->$field) : '',
                'after' => self::plain($value),
            );
        }
        if (!empty($pending['logo'])) {
            $rows[] = array('field' => 'logoSrc', 'before' => (string) $site->logoSrc, 'after' => $pending['logo'],
                            'afterImage' => SiteLogo::url($pending['logo']));
        } elseif (!empty($pending['deleteLogo'])) {
            $rows[] = array('field' => 'logoSrc', 'before' => (string) $site->logoSrc, 'after' => '');
        }
        return $rows;
    }

    private static function plain($value)
    {
        return trim(html_entity_decode(strip_tags((string) $value), ENT_QUOTES, 'UTF-8'));
    }
}
