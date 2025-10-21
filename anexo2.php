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
    $deducao = 5940;
    $aliquota = 0.078;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
   echo "o resultado do DAS é " .$calculodas;
  }
   else if($faturamento>360000 && $faturamento<720000){
    $deducao = 13860;
    $aliquota = 0.10;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
   echo "o resultado do DAS é ".$calculodas;
   }  
   else if($faturamento>720000 && $faturamento<18000000){
    $deducao = 22500;
    $aliquota = 0.112;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
   echo "o resultado do DAS é ".$calculodas;
   }
    else if($faturamento>18000000 && $faturamento<36000000){
    $deducao = 87300;
    $aliquota = 0.147;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
   echo "o resultado do DAS é ".$calculodas;
   }
   else if($faturamento>36000000 && $faturamento<48000000){
    $deducao = 378000;
    $aliquota = 0.30;
    $calcaliquota= (($faturamento*$aliquota)-$deducao)/$faturamento;
   $calculodas=$calcaliquota*$faturamentoMensal;
   echo "o resultado do DAS é ".$calculodas;
   }

  
  
  
  
    
  




?>