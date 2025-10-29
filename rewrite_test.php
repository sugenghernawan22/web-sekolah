<?php
if (in_array('mod_rewrite', apache_get_modules())) {
    echo "✅ mod_rewrite aktif";
} else {
    echo "❌ mod_rewrite belum aktif";
}
?>
