<?php header('Location: '.(in_array($_GET['p'] ?? '', ['employees','sites','departments','attendance','payroll','holidays','notes']) ? $_GET['p'] : 'index').'.php');
