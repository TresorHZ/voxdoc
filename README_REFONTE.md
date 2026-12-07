# Refonte VoxDoc : fichiers à copier

Copiez le contenu du dossier `overlay` dans C:\projets\voxdoc en conservant les dossiers (remplacez les fichiers existants) :
- public/css/voxdoc.css, public/js/voxdoc.js
- resources/views/voxdoc/*.blade.php (+ partials/), resources/views/layouts/guest.blade.php
- routes/web.php, routes/voxdoc.php
- app/Http/Controllers/OrderController.php, config/voxdoc.php

Ensuite : php artisan route:clear ; php artisan view:clear ; php artisan config:clear
La voix reste masquée tant que VOXDOC_VOICE=true n'est pas dans .env.

## Ajouts : admin, paiement manuel, pages légales
- Nouveaux fichiers : app/Http/Controllers/{AdminController,PaymentController}.php, app/Http/Middleware/EnsureAdmin.php, app/Models/PaymentRequest.php,
  app/Console/Commands/MakeAdmin.php, database/migrations/2026_12_04_000003_*, vues voxdoc/{payment,terms,privacy}.blade.php et voxdoc/admin/*
- Remplacés : routes/voxdoc.php, config/voxdoc.php, app/Jobs/ProcessOrder.php, layout, partials, layouts/guest.blade.php
- Lancer : php artisan migrate ; php artisan view:clear ; php artisan config:clear ; php artisan route:clear
- Devenir admin : php artisan voxdoc:admin votre@email.com puis ouvrir /admin
- Ajouter dans .env : PAY_HOLDER, PAY_MTN, PAY_MOOV, PAY_WHATSAPP, LEGAL_EDITOR, LEGAL_EMAIL, LEGAL_CITY
