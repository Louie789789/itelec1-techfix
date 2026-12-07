Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('category');
    $table->text('description')->nullable();
    $table->decimal('price', 10, 2);
    $table->timestamps();
});