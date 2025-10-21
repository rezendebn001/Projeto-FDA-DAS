<?php
  $faturamento = $_POST['Faturamento'];
   $faturamentoMensal = $_POST['FaturamentoMensal'];
  
   if($faturamento>0 && $faturamento<=180000){
    $deducao = 0;
    $aliquota = 0.04;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
  echo "o resultado do DAS é " .$calculodas;
  }
  else if($faturamento>180000 && $faturamento<360000){
    $deducao = 5940;
    $aliquota = 0.073;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
  echo "o resultado do DAS é " .$calculodas;
  }
   else if($faturamento>360000 && $faturamento<720000){
    $deducao = 13860;
    $aliquota = 0.095;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
  echo "o resultado do DAS é ".$calculodas;
   }  
   else if($faturamento>720000 && $faturamento<18000000){
    $deducao = 22500;
    $aliquota = 0.107;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
   echo "o resultado do DAS é ".$calculodas;
   }
    else if($faturamento>18000000 && $faturamento<36000000){
    $deducao = 87300;
    $aliquota = 0.143;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
  echo "o resultado do DAS é ".$calculodas;
   }
   else if($faturamento>36000000 && $faturamento<48000000){
    $deducao = 378000;
    $aliquota = 0.19;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
  echo "o resultado do DAS é ".$calculodas;;
   }

  
  
  
  
    
  




?>