app/
├── Http/
│   ├── Controllers/ProductController.php
│   └── Requests/
│       ├── ProductStoreRequest.php
│       └── ProductUpdateRequest.php
├── Models/
│   ├── Product.php
│   └── Category.php

database/
├── migrations/
│   ├── xxxx_create_categories_table.php
│   └── xxxx_create_products_table.php
└── seeders/CategorySeeder.php

resources/views/
├── layouts/app.blade.php
└── products/
    ├── index.blade.php  ← Grid + Stats + Filter
    ├── create.blade.php ← Form + Upload + Preview
    └── edit.blade.php   ← Edit + Replace Image