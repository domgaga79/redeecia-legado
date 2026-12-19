<?php
// inc/footer.php
// By default we include Bootstrap JS bundle. Pages that need to load it earlier can set:
//   $include_bootstrap_js = false;
$__include_bootstrap_js = true;
if (isset($include_bootstrap_js)) $__include_bootstrap_js = (bool)$include_bootstrap_js;
?>
<?php if ($__include_bootstrap_js): ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php endif; ?>
</body>
</html>
