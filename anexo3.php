<?php
  $faturamento = $_POST['Faturamento'];
   $faturamentoMensal = $_POST['FaturamentoMensal'];
  
   if($faturamento>0 && $faturamento<=180000){
    $deducao = 0;
    $aliquota = 0.06;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
   echo "o resultado do DAS é ".$calculodas;
  }
  else if($faturamento>180000 && $faturamento<360000){
    $deducao = 9360;
    $aliquota = 0.112;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
  echo "o resultado do DAS é ".$calculodas;
  }
   else if($faturamento>360000 && $faturamento<720000){
    $deducao = 17640;
    $aliquota = 0.135;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
  echo "o resultado do DAS é ".$calculodas;
   }  
   else if($faturamento>720000 && $faturamento<18000000){
    $deducao = 35640;
    $aliquota = 0.16;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
 echo "o resultado do DAS é ".$calculodas;
   }
    else if($faturamento>18000000 && $faturamento<36000000){
    $deducao = 125640;
    $aliquota = 0.21;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
 echo "o resultado do DAS é ".$calculodas;
   }
   else if($faturamento>36000000 && $faturamento<48000000){
    $deducao = 648000;
    $aliquota = 0.33;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
 echo "o resultado do DAS é ".$calculodas;
   }

  
  
  
  
    
  




?>