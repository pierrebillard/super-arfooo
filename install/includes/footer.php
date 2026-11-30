</div>
<footer class="sa-foot">
  <p><?php echo sa_e(sprintf(sa_t('footer_by'), $projectName . ' ' . $currentVersion)); ?>
    · <a href="<?php echo sa_e(SA_URL_SW); ?>" target="_blank" rel="noopener">Super Webmaster</a>
    · <?php echo sa_e(sa_t('footer_free')); ?> <a href="<?php echo sa_e(sa_url_licence(isset($lang) ? $lang : 'en')); ?>" target="_blank" rel="noopener license">Creative Commons BY 4.0</a>
    · <a href="<?php echo sa_e(SA_URL_FORUM); ?>" target="_blank" rel="noopener"><?php echo sa_e(sa_t('forum')); ?></a>
    · <a href="<?php echo sa_e(SA_URL_GITHUB); ?>" target="_blank" rel="noopener">GitHub</a></p>
</footer>
</main>
</body>
</html>
