<?php
/**
 * Super Arfooo - menus de l'administration et de la modération, décrits en données
 *
 * Écrit en novembre 2026 (remplace les menus écrits lien par lien dans chaque gabarit).
 * Chaque lien : clé du libellé, adresse interne (avec ou sans #ancre), clé facultative de l'infobulle.
 * Une section peut dépendre d'un réglage (« if »).
 */
class AdminMenu
{
    /** Menu du haut : clé de la page courante => [libellé, adresse] */
    const TOP = array(
        'admin' => array(
            'index' => array('menuMenuHeader_directory', '/admin/'),
            'setting' => array('menuMenuHeader_settings', '/admin/setting'),
            'translation' => array('menuMenuHeader_translations', '/admin/translation'),
            'ad' => array('menuMenuHeader_ad', '/admin/adSale'),
            'user' => array('menuMenuHeader_users', '/admin/user'),
            'template' => array('menuMenuHeader_templates', '/admin/template'),
            'plugin' => array('menuMenuHeader_plugins', '/admin/plugin'),
            'system' => array('menuMenuHeader_system', '/admin/system'),
        ),
        'moderation' => array(
            'site' => array('menuMenuHeader_directory', '/moderation/'),
            'main' => array('menuMenuHeader_users', '/moderation/main/changePassword'),
        ),
    );

    /** Menus de gauche : nom => sections [titre, liens, réglage requis] */
    private static function left()
    {
        return array(
            'index' => array(
                array('menuLeftIndex_site_cat', array(
                    array('menuLeftIndex_pending', '/admin/site/waiting', null, 'waiting'),
                    array('autoReview_title', '/admin/site/autoReview', null, 'autoReview'),
                    array('menuLeftIndex_revisions', '/admin/site/revisions', null, 'revisions'),
                    array('menuLeftIndex_site_cat', '/admin/category'),
                    array('menuLeftIndex_taxonomy', '/admin/taxonomy'),
                    array('menuLeftIndex_problem', '/admin/siteProblem', null, 'problems'),
                    array('menuLeftIndex_error', '/admin/site/errorCode', null, 'httpErrors'),
                    array('menuLeftIndex_banned', '/admin/site/banned'),
                    array('menuLeftIndex_search', '/admin/site/search'),
                )),
                array('menuLeftIndex_keywords', array(
                    array('menuLeftIndex_manage_keywords', '/admin/keyword'),
                ), 'keywordsEnabled'),
                array('menuLeftIndex_tags', array(array('menuLeftIndex_manage_tags', '/admin/tag'))),
                array('menuLeftIndex_referrers', array(array('menuLeftIndex_manage_referrers', '/admin/referrer'))),
                array('menuLeftIndex_partners', array(array('menuLeftIndex_manage_partners', '/admin/partner'))),
                array('menuLeftIndex_guides', array(
                    array('menuLeftIndex_manage_guides', '/admin/guide'),
                    array('menuLeftIndex_manage_blog', '/admin/guide/index/blog'),
                    array('menuLeftIndex_manage_articles', '/admin/guide/index/article'),
                )),
                array('menuLeftIndex_comments', array(array('menuLeftIndex_manage_comments', '/admin/comment', null, 'comments'))),
                array('menuLeftIndex_contact', array(array('menuLeftIndex_contact_unsent', '/admin/main/contactMessages', null, 'unsentContact'))),
                array('menuLeftIndex_sitemap', array(array('menuLeftIndex_generate_sitemap', '/admin/sitemap'))),
            ),
            'ad' => array(
                array('menuLeftAd_sales', array(
                    array('menuLeftAd_sales_orders', '/admin/adSale', null, 'adOrders'),
                    array('menuLeftAd_sales_slots', '/admin/adSale/slots'),
                )),
                array('menuLeftAd_criteria', array(
                    array('menuLeftAd_manage_criteria', '/admin/ad', 'Manage criteria'),
                ), 'legacyAdsInUse'),
                array('menuLeftAd_ad', array(
                    array('menuLeftAd_ad_index', '/admin/ad/in/index'),
                    array('menuLeftAd_ad_news', '/admin/ad/in/news'),
                    array('menuLeftAd_ad_top_hits', '/admin/ad/in/topHits'),
                    array('menuLeftAd_ad_top_rating', '/admin/ad/in/topNotes'),
                    array('menuLeftAd_ad_top_rank', '/admin/ad/in/topRank'),
                    array('menuLeftAd_ad_top_ref', '/admin/ad/in/topReferrers'),
                    array('menuLeftAd_ad_search', '/admin/ad/in/search'),
                    array('menuLeftAd_ad_contact', '/admin/ad/in/contact'),
                    array('menuLeftAd_ad_404', '/admin/ad/in/error404'),
                    array('menuLeftAd_ad_allcat', '/admin/ad/in/allcategories'),
                ), 'legacyAdsInUse'),
                array('menuLeftAd_ad_predefine', array(
                    array('menuLeftAd_ad_predefine_cat', '/admin/ad/in/predefineCategory'),
                    array('menuLeftAd_ad_predefine_websites', '/admin/ad/in/predefineSite'),
                    array('menuLeftAd_ad_predefine_keywords', '/admin/ad/in/predefineKeyword'),
                    array('menuLeftAd_ad_predefine_tags', '/admin/ad/in/predefineTag'),
                ), 'legacyAdsInUse'),
            ),
            'plugins' => array(
                array('menuLeftPlugins_plugins', array(array('menuLeftPlugins_manage_plugins', '/admin/plugin'))),
            ),
            'settings' => array(
                array('menuLeftSettings_settings', array(
                    array('menuLeftSettings_main_settings', '/admin/setting'),
                    array('appearance_title', '/admin/setting/appearance'),
                    array('menuLeftSettings_detail_page', '/admin/setting#detail'),
                    array('menuLeftSettings_images_thumbs', '/admin/setting#images'),
                    array('menuLeftSettings_submission', '/admin/setting#inscription'),
                    array('menuLeftSettings_html', '/admin/setting#htmlConfig'),
                    array('settingIndex_h2_swpagerank', '/admin/setting#swpagerank'),
                    array('settingIndex_h2_indexnow', '/admin/setting#indexnow'),
                    array('menuLeftSettings_emails', '/admin/setting#emails'),
                    array('menuLeftSettings_stats', '/admin/setting#stats'),
                    array('antispam_title', '/admin/setting/antispam'),
                    array('social_title', '/admin/setting/socialLogin'),
                    array('geoCountries_title', '/admin/setting/geo'),
                    array('menuLeftSettings_searcher', '/admin/setting#searcher'),
                    array('menuLeftSettings_cache', '/admin/setting#cache'),
                    array('menuLeftSettings_rss', '/admin/setting#rss'),
                )),
                array('menuLeftSettings_text', array(
                    array('menuLeftSettings_dir_desc', '/admin/setting/description'),
                    array('menuLeftSettings_terms', '/admin/setting/condition'),
                    array('menuLeftSettings_legal', '/admin/setting/legalNotice'),
                    array('menuLeftSettings_about', '/admin/setting/about'),
                    array('menuLeftSettings_contactPage', '/admin/setting/pageText/contact'),
                    array('menuLeftSettings_partnerPage', '/admin/setting/pageText/partner'),
                    array('menuLeftSettings_email', '/admin/setting/email'),
                )),
                array('menuLeftSettings_pay_sys', array(
                    array('adminOffers_title', '/admin/setting/offers'),
                    array('menuLeftSettings_pay_proc', '/admin/setting/paymentProcessor'),
                    array('menuLeftSettings_manage_criteria', '/admin/setting/package'),
                )),
            ),
            'translations' => array(
                array('menuLeftTranslations_title', array(
                    array('menuLeftTranslations_texts', '/admin/translation'),
                    array('menuLeftTranslations_languages', '/admin/setting'),
                )),
            ),
            'system' => array(
                array('menuLeftSystem_version', array(
                    array('menuLeftSystem_check_updates', '/admin/system'),
                    array('dbUpdate_title', '/admin/system/databaseUpdate'),
                    array('menuLeftSystem_account', '/admin/system/account'),
                )),
                array('menuLeftSystem_data_php', array(
                    array('menuLeftSystem_optimize', '/admin/system/optimize'),
                    array('menuLeftSystem_save', '/admin/system/save'),
                    array('menuLeftSystem_restore', '/admin/system/restore'),
                )),
                array('menuLeftSystem_system', array(array('menuLeftSystem_infos', '/admin/system/information'))),
                array('menuLeftSystem_check', array(
                    array('menuLeftSystem_update_thumbs', '/admin/system/thumb'),
                    array('menuLeftSystem_backlink', '/admin/system/backlink'),
                )),
            ),
            'templates' => array(
                array('menuLeftTemplates_templates', array(array('menuLeftTemplates_manage_templates', '/admin/template'))),
            ),
            'users' => array(
                array('menuLeftUsers_users', array(
                    array('menuLeftUsers_change_pass', '/admin/user'),
                    array('menuLeftUsers_admin', '/admin/user/administrator'),
                    array('menuLeftUsers_moderators', '/admin/user/moderator'),
                    array('menuLeftUsers_webmasters', '/admin/user/webmaster'),
                )),
                array('menuLeftUsers_security', array(
                    array('menuLeftUsers_ban_ip', '/admin/user/banIp'),
                    array('menuLeftUsers_ban_email', '/admin/user/banEmail'),
                    array('menuLeftUsers_ban_website', '/admin/site/banSite'),
                    array('menuLeftUsers_ban_tags', '/admin/tag/banTag'),
                )),
                array('menuLeftUsers_newsletter', array(
                    array('menuLeftUsers_send_newsletter', '/admin/user/newsletter'),
                    array('menuLeftUsers_export_email', '/admin/user/newsletterEmail'),
                )),
            ),
            'moderationIndex' => array(
                array('menuLeftIndex_site_cat', array(array('menuLeftIndex_pending', '/moderation/', 'Waiting sites', 'waiting'))),
            ),
            'moderationUsers' => array(
                array('menuLeftUsers_users', array(array('menuLeftUsers_change_pass', '/moderation/main/changePassword', 'Moderator'))),
            ),
        );
    }

    /**
     * Sections d'un menu de gauche, prêtes pour le gabarit :
     * [['title' => ..., 'links' => [['label', 'href', 'title'], ...]], ...]
     */
    public static function sections($menu)
    {
        $all = self::left();
        $sections = array();
        foreach (isset($all[$menu]) ? $all[$menu] : array() as $section) {
            if (isset($section[2]) && !($section[2] === 'legacyAdsInUse' ? self::legacyAdsInUse() : Config::get($section[2]))) {
                continue;
            }
            $links = array();
            foreach ($section[1] as $link) {
                $count = isset($link[3]) ? self::count($link[3]) : 0;
                $links[] = array(
                    'label' => _t($link[0]),
                    'href' => self::href($link[1]),
                    'title' => isset($link[2]) ? _t($link[2]) : '',
                    // Badge du nombre d'éléments qui attendent l'annuairiste (rien à 0)
                    'count' => $count > 99 ? '99+' : ($count > 0 ? (string) $count : ''),
                    'muted' => isset($link[3]) && in_array($link[3], self::MUTED_COUNTS, true),
                );
            }
            $sections[] = array('title' => _t($section[0]), 'links' => $links);
        }
        return $sections;
    }

    /** Compteurs affichés en gris : rien d'urgent (une fiche en erreur HTTP, une validation automatique déjà en ligne) */
    const MUTED_COUNTS = array('httpErrors', 'autoReview');

    /**
     * Nombre d'éléments d'une liste du menu, compté comme la page de la liste :
     * sites en attente sans correction demandée (SiteListModel::getWaitingSites), validations automatiques à relire,
     * modifications en attente, problèmes signalés, fiches en erreur HTTP, avis à valider, publicités à relire.
     * Une requête par compteur et par page ; 0 si la table manque ou si la requête échoue.
     */
    private static function count($key)
    {
        static $cache = array();
        if (array_key_exists($key, $cache)) {
            return $cache[$key];
        }
        $p = Config::get("DB_PREFIX");
        $queries = array(
            'waiting' => array("{$p}sites", "status = 'waiting' AND correctionReason IS NULL"),
            'autoReview' => array("{$p}sites", "status = 'validated' AND moderatorId = -1 AND humanReviewedDate IS NULL"),
            'revisions' => array("{$p}sites", "pendingChanges IS NOT NULL"),
            'problems' => array("{$p}siteproblems pr INNER JOIN {$p}sites s ON s.siteId = pr.siteId", ""),
            'httpErrors' => array("{$p}sites", "httpCode IS NOT NULL AND httpCode <> 200"),
            'comments' => array("{$p}comments c INNER JOIN {$p}sites s ON s.siteId = c.siteId", "c.validated = '0'"),
            'adOrders' => array("{$p}adbookings", "status = 'pending'"),
        );
        // Messages de contact gardés faute d'envoi : un fichier, pas une table
        if ($key === 'unsentContact') {
            return $cache[$key] = UnsentContactMessages::count();
        }
        $n = 0;
        if (isset($queries[$key]) && ($key !== 'adOrders' || SponsoredAds::installed())) {
            try {
                $n = Database::getInstance()->sqlCount($queries[$key][0], $queries[$key][1]);
            } catch (Throwable $e) {
                $n = 0;
            }
        }
        return $cache[$key] = $n;
    }

    /** Menu du haut d'une partie (admin ou moderation), avec l'entrée courante marquée */
    /**
     * L'ancienne publicité d'Arfooo (codes à coller par critère et par zone) sert-elle sur cet annuaire ?
     * Masquée sinon : les emplacements vendus la remplacent, et deux systèmes côte à côte égaraient l'annuairiste.
     */
    private static function legacyAdsInUse()
    {
        static $used = null;
        if ($used === null) {
            $p = Config::get("DB_PREFIX");
            try {
                $db = Database::getInstance();
                $used = $db->sqlCount("{$p}ads") + $db->sqlCount("{$p}adcriterias") > 0;
            } catch (Throwable $e) {
                $used = false;
            }
        }
        return $used;
    }

    public static function top($area, $current)
    {
        $items = array();
        foreach (isset(self::TOP[$area]) ? self::TOP[$area] : array() as $key => $item) {
            $items[] = array('key' => $key, 'label' => _t($item[0]), 'href' => self::href($item[1]), 'current' => $key === $current);
        }
        return $items;
    }

    /** Adresse lisible d'un chemin interne, l'ancre éventuelle gardée */
    private static function href($path)
    {
        $parts = explode('#', $path, 2);
        return AppRouter::getRewrittedUrl($parts[0]) . (isset($parts[1]) ? '#' . $parts[1] : '');
    }
}
