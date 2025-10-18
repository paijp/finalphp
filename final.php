<?php


class	finaltype {
	var	$name;
	var	$parlist;
	function	__construct($name, $parlist = null) {
		$this->name = $name;
		if ($parlist === null)
			$parlist = array();
		$this->parlist = $parlist;
	}
	function	getvalue($r) {
		$s = "v_".$this->name;
		return @$r->$s."";
	}
	function	gettableheader() {
		return $this->name;
	}
	function	gettabledata($r) {
		$s = "v_".$this->name;
		return @$r->$s."";
	}
	function	getformheader($r) {
		return $this->name;
	}
	function	getformbodyhtml($r) {
		if (($v = $this->getvalue($r)) != "")
			return htmlspecialchars($v, ENT_QUOTES);
		return '<input type="text" name="'.$this->name.'">';
	}
	function	ispostvalid($r) {
		if (!ispost())
			return 0;
		if ($this->getvalue($r) != "")
			return 1;
		if (($v = @$_POST[$this->name]) == "")
			return 0;
		$s = "v_".$this->name;
		$r->$s = $v;
		return 1;
	}
}


class	finaltype_lidme	extends	finaltype {
	function	gettabledata($r) {
		global	$tablelist;

		if (($v = $this->getvalue($r)) == "")
			return "";
		if (($rl = $tablelist["login"]->getrecord((int)$v)) === null)
			return "";
		return $rl->v_login;
	}
	function	getformheader($r) {
		global	$tablelist;
		
		if (($v = $this->getvalue($r)) == "")
			return "";
		if (($rl = $tablelist["login"]->getrecord((int)$v)) === null)
			return "";
		return parent::getformheader($r);
	}
	function	getformbodyhtml($r) {
		global	$tablelist;
		
		if (($v = $this->getvalue($r)) == "")
			return "";
		if (($rl = $tablelist["login"]->getrecord((int)$v)) === null)
			return "";
		return htmlspecialchars($rl->v_login, ENT_QUOTES);
	}
	function	ispostvalid($r) {
		global	$loginrecord;
		
		if (!ispost())
			return 0;
		$s = "v_".$this->name;
		if (@$r->$s != "")
			return 1;
		$r->$s =$loginrecord->id;
		return 1;
	}
}


class	finaltype_lidselect	extends	finaltype {
	function	gettabledata($r) {
		global	$tablelist;
		
		$t = $tablelist["login"];
		if (($v = $this->getvalue($r)) != "") {
			$rl = $t->getrecord((int)$v);
			if ($rl->id <= 0)
				return "";
			return $rl->v_login;
		}
		return "";
	}
	function	getformbodyhtml($r) {
		global	$tablelist;
		
		$t = $tablelist["login"];
		if (($v = $this->getvalue($r)) != "") {
			$rl = $t->getrecord((int)$v);
			if ($rl->id <= 0)
				return "";
			return htmlspecialchars($rl->v_login, ENT_QUOTES);
		}
		$ret = '<select name="'.$this->name.'" size="0">';
		$ret .= '<option value="0" selected>(select)</option>';
		foreach ($t->getrecordidlist("order by id") as $lid) {
			$rl = $t->getrecord($lid);
			$ret .= '<option value="'.$rl->id.'">'.htmlspecialchars($rl->v_login).'</option>';
		}
		$ret .= "</select>";
		return $ret;
	}
	function	ispostvalid($r) {
		global	$tablelist;
		
		if (!ispost())
			return 0;
		if ($this->getvalue($r) != "")
			return 1;
		if (($id = (int)@$_POST[$this->name]) <= 0)
			return 0;
		$rl = $tablelist["login"]->getrecord($id);
		if ($rl->id <= 0)
			return 0;
		$s = "v_".$this->name;
		$r->$s = $id;
		return 1;
	}
}


class	finaltype_timenow	extends	finaltype {
	function	gettabledata($r) {
		if (($v = $this->getvalue($r)) == "")
			return "";
		return date("Y-m-d H:i:s", (int)$v);
	}
	function	getformbodyhtml($r) {
		if (($v = $this->getvalue($r)) != "")
			return htmlspecialchars(date("Y-m-d H:i:s", (int)$v), ENT_QUOTES);
		return "";
	}
	function	ispostvalid($r) {
		global	$sys;
		
		if (!ispost())
			return 0;
		$s = "v_".$this->name;
		if (@$r->$s != "")
			return 1;
		$r->$s =$sys->now;
		return 1;
	}
}


class	finaltype_textline extends finaltype {
}


class	finaltype_textarea extends finaltype {
	function	gettabledata($r) {
		if (strlen($v = $this->getvalue($r)) > 10)
			$v = subtsr($v, 0, 10)."...";
		return $v;
	}
	function	getformbodyhtml($r) {
		if (($v = $this->getvalue($r)) != "")
			return nl2br(htmlspecialchars($v, ENT_QUOTES));
		return '<textarea name="'.$this->name.'" cols="30" rows="10"></textarea>';
	}
}


class	finalstep {
	var	$name;
	var	$fieldlist;
	var	$recordidlist;
	var	$isnew = 0;
	var	$iswritable = 0;
	var	$wheresql = "";
	var	$wherearglist;
	function	__construct($name, $fieldlist, $mode = "-") {
		$this->name = $name;
		$this->fieldlist = $fieldlist;
		$this->recordidlist = array();
		if (count($this->fieldlist) == 0)
			$this->isnew = 1;
		if (preg_match('/[+]/', $mode))
			$this->iswritable = 1;
		$this->wherearglist = array();
	}
}


class	finalrole {
	var	$name;
	var	$is4me = 1;
	var	$wheresql = "1";
	var	$wherearglist;
	var	$steplist;
	var	$stepid4recordid;
	function	__construct($name) {
		$this->name = $name;
		$this->wherearglist = array();
		$this->steplist = array();
		$this->stepid4recordid = array();
	}
}


$finaltablelist = array();
class	finaltable extends table {
	var	$rolelist;
	var	$roleid4name;
	var	$isregisted = 0;
	var	$isscaned = 0;
	
	function	__construct($recordid = null, $configlist = null) {
		parent::__construct($recordid, $configlist);
		$this->rolelist = array();
		$this->roleid4name = array();
	}
	function	onload() {
		global	$finaltablelist;

		if (($this->isregisted))
			return;
		$this->isregisted = 1;
		
		$finaltablelist[] = $this;
		
		$newconfiglist = array();
		$fieldlist = array();
		foreach ($this->configlist as $line) {
			$line = str_replace("/*indexed*/", "", $line);
			$a = explode("/*", $line, 2);		# */
			if (($s = trim($a[0])) != "")
				$newconfiglist[] = $s;
			if (count($a) < 2)
				continue;
			$parlist = preg_split("/[ \t]+/", trim(str_replace("*/", "", $a[1])));
			$a0 = preg_split("/[ \t]+/", trim($a[0]), 2);
			if (count($a0) < 2) {
				$this->procroleconfig($parlist, $fieldlist);
				continue;
			}
			$s = "finaltype_".array_shift($parlist);
			$field = new $s($a0[0], $parlist);
			$fieldlist[$a0[0]] = $field;
			foreach ($this->rolelist as $role) {
				$laststepid = count($role->steplist) - 1;
				$laststep = $role->steplist[$laststepid];
				if (($laststep->iswritable))
					$laststep->fieldlist[] = $field;
			}
		}
		$this->configlist = $newconfiglist;
	}
	function	createtable() {
		$this->onload();
		parent::createtable();
	}
	function	procroleconfig($parlist, $fieldlist) {
		global	$loginrecord;
		
		if (!preg_match('/^([-+]+)(.*)/', array_shift($parlist), $a))
			return;
		$stepmode = $a[1];
		$rolename = $a[2];
		if (($roleid = @$this->roleid4name[$rolename]) !== null)
			$role = $this->rolelist[$roleid];
		else {
			$roleid = count($this->rolelist);
			$role = new finalrole($rolename);
			$this->rolelist[$this->roleid4name[$rolename] = $roleid] = $role;
			foreach ($parlist as $par) {
				if (@$loginrecord === null) {
					$role->wheresql .= " and 0";
					$role->is4me = 0;
					break;
				}
				if (preg_match('/^=(lid.*)/', $par, $a)) {
					$role->wheresql .= " and ".$a[1]." = ?";
					$role->wherearglist[] = $loginrecord->id;
					continue;
				}
				if (preg_match('/^=(is.*)/', $par, $a)) {
					$s = "v_".$a[1];
					if (@$loginrecord->$s == 0)
						$role->is4me = 0;
					continue;
				}
			}
		}
		$step = new finalstep($stepname = array_pop($parlist), $fieldlist, $stepmode);
		$role->steplist[$stepid = count($role->steplist)] = $step;
		
		$sql = "where ".$role->wheresql;
		$arglist = $role->wherearglist;
		foreach ($fieldlist as $k => $v) {
			$sql .= " and {$k} != ?";
			$arglist[] = "";
		}
		$sql .= " order by id";
		$step->wheresql = $sql;
		$step->wherearglist = $arglist;
	}
	function	scan() {
		if (($this->isscaned))
			return;
		$this->isscaned = 1;
		$this->onload();
		foreach ($this->rolelist as $role) {
			foreach ($role->steplist as $stepid => $step)
				foreach ($this->getrecordidlist($step->wheresql, $step->wherearglist) as $id)
					$role->stepid4recordid[$id] = $stepid;
			foreach ($role->stepid4recordid as $recordid => $stepid)
				$role->steplist[$stepid]->recordidlist[] = $recordid;
		}
	}
}


function	bq_finaltree()
{
	global	$finaltablelist;
	
	$ret = "";
	foreach ($finaltablelist as $tid => $t) {
		$t->scan();
#header("Content-Type: text/plain");
#var_dump($finaltablelist);
#die();
		$ret0 = "";
		foreach ($t->rolelist as $rid => $role) {
			if ($role->is4me == 0)
				continue;
			$list = array();
			foreach ($role->steplist as $sid => $step) {
				$s = "";
				if (count($list) == 0)
					$s = " ┗";
				else
					$s = " ┣";
				$op = $cl = "";
				if ((@$_GET["t"] === (string)$tid)&&(@$_GET["r"] === (string)$rid)&&(@$_GET["s"] === (string)$sid)) {
					$op = "<b>";
					$cl = "</b>";
				}
				$s .= $op.'<a href="?t='.$tid.'&r='.$rid.'&s='.$sid.'&id=0">';
				$s .= htmlspecialchars($step->name);
				$s .= "</a> (".count($step->recordidlist).")".$cl;
				$list[] = $s;
			}
			$list[] = htmlspecialchars($role->name);
			$list = array_reverse($list);
			if ($ret0 == "")
				$ret0 = ' ┗'.implode("<br />\n 　", $list)."<br />\n";
			else
				$ret0 = ' ┣'.implode("<br />\n ┃", $list)."<br />\n".$ret0;
		}
		if ($ret0 != "")
			$ret .= htmlspecialchars($t->tablename)."<br />\n{$ret0}";
	}
	return array($ret);
}


function	bq_finaltable()
{
	global	$finaltablelist;
	
	if (@$_GET["t"]."" === "")
		return array("");
	if (($t = $finaltablelist[$tid = (int)@$_GET["t"]]) === null)
		return array("");
	$t->scan();
	if (($role = $t->rolelist[$rid = (int)@$_GET["r"]]) === null)
		return array("");
	if (($step = $role->steplist[$sid = (int)@$_GET["s"]]) === null)
		return array("");
	$ret = "<tr><th>id";
	foreach ($step->fieldlist as $field)
		$ret .= "<th>".htmlspecialchars($field->gettableheader());
	$ret .= "\n";
	foreach ($step->recordidlist as $id) {
		$op = $cl = "";
		if ((int)@$_GET["id"] == $id) {
			$op = "<b>";
			$cl = "</b>";
		}
		$r = $t->getrecord($id);
		$ret .= '<tr><td>'.$op.'<a href="?t='.$tid.'&r='.$rid.'&s='.$sid.'&id='.$id.'">'."{$id} edit</a>{$cl}";
		foreach ($step->fieldlist as $field)
			$ret .= "<td>".htmlspecialchars($field->gettabledata($r));
	}
	if ((@$step->isnew)) {
		$op = $cl = "";
		if ((int)@$_GET["id"] == 0) {
			$op = "<b>";
			$cl = "</b>";
		}
		$ret .= '<tr><td>'.$op.'<a href="?t='.$tid.'&r='.$rid.'&s='.$sid.'&id=0">Add</a>'.$cl;
		foreach ($step->fieldlist as $field)
			$ret .= "<td>";
	}
	return array($ret);
}


function	bq_finalform()
{
	global	$sys;
	global	$finaltablelist;
	
	if (@$_GET["t"]."" === "")
		return array("");
	if (($t = $finaltablelist[$tid = (int)@$_GET["t"]]) === null)
		return array("");
	$t->scan();
	if (($role = $t->rolelist[$rid = (int)@$_GET["r"]]) === null)
		return array("");
	if (($step = $role->steplist[$sid = (int)@$_GET["s"]]) === null)
		return array("");
	if (($id = (int)@$_GET["id"]) > 0) {
		if (in_array($id, $step->recordidlist) == 0)
			return array("");
		$r = $t->getrecord($id);
		if ($r->id <= 0)
			return array("");
	} else if (($step->isnew))
		$r = $t->getrecord();
	else
		return array("");
	if ((ispost())) {
		$ispostvalid = 1;
		foreach ($step->fieldlist as $field)
			$ispostvalid &= $field->ispostvalid($r);
		if (($ispostvalid))
			$r->update();
		header("Location: {$sys->urlbase}/{$sys->debugfn}/{$sys->target}.html?t={$tid}&r={$rid}&s={$sid}&id={$id}");
		log_die();
	}
	$ret = "";
#	$ret .= "<tr><th>id<td>{$id}\n";
	$isupdatable = 0;
	foreach ($step->fieldlist as $field) {
		if ($field->getvalue($r) == "")
			$isupdatable = 1;
		$ret .= "<tr><th>".htmlspecialchars($field->getformheader($r));
		$ret .= "\n<td>".$field->getformbodyhtml($r)."\n";
	}
	if (($isupdatable))
		$ret .= '<tr><th colspan="2"><input type="submit">';
	return array($ret);
}




