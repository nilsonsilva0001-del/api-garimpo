public function up(): void {
    Schema::table('users', function (Blueprint $table) {
        $table->string('tipo')->default('cliente'); // master, revendedor ou cliente
        $table->integer('dono_id')->nullable();     // Para saber de qual revendedor é o cliente
    });
}