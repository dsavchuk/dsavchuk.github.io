<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<!-- saved from url=http://www.math.tamu.edu/~savchuk/142notes.php -->
<HTML>
<HEAD>
<TITLE>Thank you for leaving the message</TITLE>
<LINK href="../../class.css" type=text/css rel=stylesheet>
</HEAD>
<BODY>

<table width=100% border="0" cellpadding=0 cellspacing=0>
  <tr><td align="center"><p class=hcenter>Web page of Dmytro Savchuk</p></td>
  <tr bgcolor="#132c9c" height=1><td></td>
  <tr><td align="center">
    <P class="pcenter">
    <A href="index.php">home</A> |
    <A href="teaching.php">teaching</A> |
    <A href="research.php">research</A> |
    <A href="puzzles.php">puzzles</A> |
    <A href="personal.php">personal</A>
    </P></td>
  <tr bgcolor="#132c9c" height=1><td class="text"></td>
</table>


<?php

if (isset($_REQUEST['message']))
  {
  $message = $_REQUEST['message'] ;

  mail( "savchuk@usf.edu", "Comment from Web-Page", "From:" . " " . $_SERVER["HTTP_REFERER"] . "\n" . $_SERVER["REMOTE_ADDR"]. "\n\n" . $message, "From: email.php" );

  echo "<p class =text>Thanks for leaving the message</p>
  <p><a href=".$_SERVER["HTTP_REFERER"].">$link_name</a></p>
  ";
  }

else
  {
  echo "<p class =text>The message was not sent. Try to fill out the form once again</p>
  <p><a href=".$_SERVER["HTTP_REFERER"].">$linkname</a></p>
  ";
  }
?>

</body>
</html>
