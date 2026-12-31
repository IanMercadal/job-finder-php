<?php

use App\Models\Company;

require __DIR__ . '/../bootstrap.php';

view('companies', 'Companies', ['result' => (new Company(db()))->all(positive_int($_GET['page'] ?? 1))]);
