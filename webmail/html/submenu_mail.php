<!-- start of $Id: submenu_mail.php 2610 2014-04-28 08:48:56Z oheil $ -->
<?php
  if (!isset($conf->loaded))
    die('Hacking attempt');

	$display_images = (isset($_REQUEST['display_images']) && $_REQUEST['display_images'] == 1) ? '1' : '0';
	$csrf_nonce="";
	if( isset($_SESSION['csrf_nonce']) ) {
		$csrf_nonce=$_SESSION['csrf_nonce'];
	}
?>

<script type="text/javascript">
async function prompt_delete(email) {
	var url = 'delete.php?delete_mode=1&mail='+email+'&only_one=1"';
	const res = await fetch(url, {
		headers: { 'X-NOCC-CSRF': '<?php echo $csrf_nonce; ?>' }
	});
	await res.blob();
	url = '<?php echo "action.php?".NOCC_Session::getUrlGetSession() ?>';
	document.location.href = url;
}
</script>

<div class="submenu">
  <ul>
    <li>
      <a href="action.php?<?php echo NOCC_Session::getUrlGetSession();?>&action=write"><?php echo convertLang2Html($html_new_msg) ?></a>
    </li>
    <li>
      <a href="action.php?<?php echo NOCC_Session::getUrlGetSession();?>&action=reply&amp;mail=<?php echo $content['msgnum'] ?>&amp;display_images=<?php echo $display_images ?>"><?php echo convertLang2Html($html_reply) ?></a>
    </li>
    <li>
      <a href="action.php?<?php echo NOCC_Session::getUrlGetSession();?>&action=reply_all&amp;mail=<?php echo $content['msgnum'] ?>&amp;display_images=<?php echo $display_images ?>"><?php echo convertLang2Html($html_reply_all) ?></a>
    </li>
    <li>
      <a href="action.php?<?php echo NOCC_Session::getUrlGetSession();?>&action=forward&amp;mail=<?php echo $content['msgnum'] ?>"><?php echo convertLang2Html($html_forward) ?></a>
    </li>
    <li>
      <a href="down_mail.php?<?php echo NOCC_Session::getUrlGetSession();?>&mail=<?php echo $content['msgnum'] ?>"><?php echo convertLang2Html($html_down_mail) ?></a>
    </li>
    <li>
      <a href="action.php?<?php echo NOCC_Session::getUrlGetSession();?>" onclick="if (confirm('<?php echo $html_del_msg ?>')) prompt_delete(<?php echo $content['msgnum']; ?>); else return false;"><?php echo convertLang2Html($html_delete) ?></a>
    </li>
  </ul>
</div>
<!-- end of $Id: submenu_mail.php 2610 2014-04-28 08:48:56Z oheil $ -->
