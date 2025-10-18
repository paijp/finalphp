<?php

require("env.php");
require("builtinfunc.php");
require("loginrecord.php");
require("final.php");

$sys->rootpage = "tree";

class	login_table	extends	a_login_table {
}
new login_table();
$sys->lid = "login";


class	message_table extends finaltable {
	function	getconfig() {
		return parent::getconfig().<<<EOO
/* +writer =lidfrom new */
lidfrom	text	/* lidme */
/* +writer writing */
lidto	text	/* lidselect */
subject	text	/* textline */
body	text	/* textarea */
/* -writer unread */
/* +reader =lidto unread */
isread	text	/* timenow */
/* -writer read*/
/* -reader read*/

EOO;
	}
}
new message_table();
