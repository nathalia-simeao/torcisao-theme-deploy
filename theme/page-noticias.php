<?php
/**
 * Template Name: Notícias
 *
 * Mesma listagem do Blog (page-blog.php), só com os posts da categoria "Notícias".
 * Para publicar uma notícia: Posts > Adicionar novo e marcar a categoria "Notícias".
 *
 * @package Torcisao_Trefilados
 */
$GLOBALS['torcisao_listing_mode'] = 'noticias';
require get_template_directory() . '/page-blog.php';
