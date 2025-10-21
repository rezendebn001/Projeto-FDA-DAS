<?php
  $faturamento = $_POST['Faturamento'];
   $faturamentoMensal = $_POST['FaturamentoMensal'];
  
   if($faturamento>0 && $faturamento<=180000){
    $deducao = 0;
    $aliquota = 0.045;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
  echo "o resultado do DAS é ".$calculodas;
  }
  else if($faturamento>180000 && $faturamento<360000){
    $deducao = 8100;
    $aliquota = 0.09;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
  echo "o resultado do DAS é ".$calculodas;
  }
   else if($faturamento>360000 && $faturamento<720000){
    $deducao = 12420;
    $aliquota = 0.102;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
   echo "o resultado do DAS é ".$calculodas;
   }  
   else if($faturamento>720000 && $faturamento<18000000){
    $deducao = 39780;
    $aliquota = 0.14;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
   echo "o resultado do DAS é ".$calculodas;
   }
    else if($faturamento>18000000 && $faturamento<36000000){
    $deducao = 183780;
    $aliquota = 0.22;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
  echo "o resultado do DAS é ".$calculodas;
   }
   else if($faturamento>36000000 && $faturamento<48000000){
    $deducao = 828000;
    $aliquota = 0.33;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
 echo "o resultado do DAS é ".$calculodas;
   }

  
  
  
  
    
  




?>