<?php
require __DIR__ . '/vendor/autoload.php';
if (class_exists('Illuminate\Database\Eloquent\Model')) {
    echo "Model class found.\n";
} else {
    echo "Model class NOT found.\n";
    exit(1);
}
if (class_exists('Modules\Delivery\Infrastructure\Persistence\BookingEloquentModel')) {
    echo "BookingEloquentModel class found.\n";
} else {
    echo "BookingEloquentModel class NOT found.\n";
    # This is the specific one failing, but the error said Model was unknown.
    # If Model is unknown to this file, then loading this file might fail or introspection fails.
}