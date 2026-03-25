<?php

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Chapter;

class PostAndChapterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $post1 = Post::create([
            'id_module' => 1,
            'id_submodule' => 1,
            'id_user' => 1,
            'title' => "Post 1",
            'description' => "Ejemplo Post Prueba 1"
        ]);

        $post2 = Post::create([
            'id_module' => 1,
            'id_submodule' => 1,
            'id_user' => 1,
            'title' => "Post 2",
            'description' => "Ejemplo Post Prueba 2"
        ]);

        $post3 = Post::create([
            'id_module' => 1,
            'id_submodule' => 1,
            'id_user' => 1,
            'title' => "Post 3",
            'description' => "Ejemplo Post Prueba 3"
        ]);

        $post4 = Post::create([
            'id_module' => 1,
            'id_submodule' => 1,
            'id_user' => 1,
            'title' => "Post 4",
            'description' => "Ejemplo Post Prueba 4"
        ]);

        $post5 = Post::create([
            'id_module' => 1,
            'id_submodule' => 1,
            'id_user' => 1,
            'title' => "Post 5",
            'description' => "Ejemplo Post Prueba 5"
        ]);

        $post6 = Post::create([
            'id_module' => 1,
            'id_submodule' => 1,
            'id_user' => 1,
            'title' => "Post 6",
            'description' => "Ejemplo Post Prueba 6"
        ]);

        $post7 = Post::create([
            'id_module' => 1,
            'id_submodule' => 1,
            'id_user' => 1,
            'title' => "Post 7",
            'description' => "Ejemplo Post Prueba 7"
        ]);

        /*$chapter1 = Chapter::create([
            'id_post' => 1,
            'name' => "Articulo 1",
            'path_file' => "Wishes_Fountain_Files/prueba_archivos/Vista_de_actualización_con_transporte.pdf"
        ]);*/
    }
}
