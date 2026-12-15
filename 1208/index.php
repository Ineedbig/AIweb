<html>
<body bgcolor=Aqua text=black>
<marquee><h1>放水放過頭</marquee>

<form action="" method="post">

<p> 類別<br>
	泰山純水		(20)<input type=checkbox name='Mountain' value=1>
	<img src=123.jpg width=500><br>
	黑松純水		(20)<input type=checkbox name='bk' value=1>
	<img src=321.jpg width=500>
		
	<p>瓶蓋鬥士(隨機出貨 一隻300元)<img src=fire.jpg width=250><br>
	<input type=radio name="瓶蓋" value="1" <label>1</label>
	<input type=radio name="瓶蓋" value="2" <label>2</label>
	<input type=radio name="瓶蓋" value="3" <label>3</label>
	<input type=radio name="瓶蓋" value="4" <label>4</label>
	<p><input type="submit" value="點我送出">
	
</form>
</body>
</html>

<?php
	error_reporting(0);
	$Mountain	=$_POST['Mountain'];
	$bk			=$_POST['bk'];
	$瓶蓋		=$_POST['瓶蓋'];
	$sum		=0;
	if($Mountain) {echo "你買了泰山純水，真好喝!"; $sum+=20;}
	if($bk) {echo "你買了黑松純水，真好喝!"; $sum+=20;}
	if($瓶蓋) {echo "你買了 $瓶蓋 隻瓶蓋鬥士，寄 $瓶蓋 隻一樣的給你。"; $sum+=$瓶蓋*300;}
	if($Mountain || $bk)echo "總價 $sum 元已從帳戶扣款，不客氣。";
	else echo "需要至少買一瓶水!";
?>