<?php
/* Настройки для подключения к контейнеру 'db' */
$i = 0;
$i++;
$cfg['Servers'][$i]['host'] = 'db'; // Имя сервиса в docker-compose
$cfg['Servers'][$i]['port'] = '3306';
$cfg['Servers'][$i]['user'] = 'root';
$cfg['Servers'][$i]['password'] = 'root';
$cfg['Servers'][$i]['auth_type'] = 'cookie'; // Это включит форму входа!
$cfg['Servers'][$i]['AllowNoPassword'] = false;