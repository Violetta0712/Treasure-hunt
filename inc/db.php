<?php
  /** @var \PDO $db - připojení k databázi */
  $db = new PDO('mysql:host=185.129.138.58;dbname=f185660;charset=utf8', 'f185660', '8xJs35L3');

  $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);