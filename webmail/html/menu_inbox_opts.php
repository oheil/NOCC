<!-- start of $Id: menu_inbox_opts.php 1685 2009-01-10 00:10:33Z gerundt $ -->
<?php
  if (!isset($conf->loaded))
    die('Hacking attempt');
?>
                          <table>
                            <tr>
                              <td class="menuOpts left">
                                <input id="inverted-check-h6c" type="button" class="button" value="<?php echo convertLang2Html($html_select_all); ?>" />
				<script type='text/javascript' <?php echo csp_nonce();?>>
					var el = document.getElementById('inverted-check-h6c');
					["click", "select"].forEach(type => {
						el.addEventListener(type, InvertCheckedMsgs);
					});
				</script>
                              </td>
                              <td class="menuOpts center">
                              <?php
                                if ($pop->is_imap() && $pop->get_folder_count() > 1) {
                                  $html_target_select = $pop->html_folder_select('target_folder', '');
                              ?>
                                <input type="submit" class="button" name="move_mode" value="<?php echo convertLang2Html($html_move); ?>" /> <?php echo convertLang2Html($html_or); ?>
                                <input type="submit" class="button" name="copy_mode" value="<?php echo convertLang2Html($html_copy); ?>" />
                                <label for="target_folder"><?php echo convertLang2Html($html_messages_to); ?></label>
                                <?php echo $html_target_select; ?>
                              <?php
                                }
                              ?>
                              </td>
                              <td class="menuOpts right">
                                <?php
                                  if ($pop->is_imap()) {
                                ?>
                                <input type="submit" name="mark_read_mode" class="button" value="<?php echo convertLang2Html($html_mark_as); ?>" />
                                <select class="button" name="mark_mode">
                                  <option value="read"><?php echo convertLang2Html($html_read); ?></option>
                                  <option value="unread"><?php echo convertLang2Html($html_unread); ?></option>
                                </select>
                                <?php
                                  }
                                ?>
                                <input type="submit" name="forward_mode" class="button" value="<?php echo $html_forward; ?>" />
                                <input id="delete-5gf" type="submit" name="delete_mode" class="button" value="<?php echo $html_delete; ?>" />
				<script type='text/javascript' <?php echo csp_nonce();?>>
					document.getElementById('delete-5gf').addEventListener('click',function(){
						if( confirm('<?php echo $html_del_msg; ?>') ) return true; else return false;
					});
				</script>
                              </td>
                            </tr>
                          </table>
<!-- end of $Id: menu_inbox_opts.php 1685 2009-01-10 00:10:33Z gerundt $ -->
