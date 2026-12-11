<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
<!DOCTYPE html>
<html lang="<?=$this->lang->line('iso_code')?>">
	<head>
		<title><?=$title?></title>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width">
		<meta name="description" content="<?=$this->lang->line('meta_description')?>"/>
		<link rel="stylesheet" type="text/css" href="<?=base_url('assets/css/styles.css')?>"/>
		<meta name="csrf-name" content="<?=$this->security->get_csrf_token_name()?>"/>
		<meta name="csrf-hash" content="<?=$this->security->get_csrf_hash()?>"/>
		<link rel="icon" type="image/png" href="<?=base_url('assets/images/favicon.png')?>"/>
	</head>
<body>
