<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Chapter;
use App\Models\Module;
use App\Models\Submodule;
use View;
use URL;
use DB;
use WishesFountain;

class PostController extends Controller
{

    private $urlFilesWF = "Wishes_Fountain_Files";
    private $urlPostsBanners = "dashboard/posts_assets/banners";

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getPosts($id_module, $id_submodule = null)
    {
        $posts = Post::where('id_module', $id_module)
                    //->where('id_submodule', $id_submodule)
                    ->get();

        $module = Module::find($id_module);

        $module['banner'] = URL::to($this->urlPostsBanners.'/'.WishesFountain::wf_makeFileName($module['name']).'.jpg');

        return View::make('main.postsmenu',compact('module', 'posts', 'id_module', 'id_submodule'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getPostContent($id_module, $id_submodule, $id_post){

        $post = Post::find($id_post);

        $file = URL::to($post->getChapters()->get()[0]['path_file']);
        //dd($file);
        return View::make('main.postdetaildemo',compact('post', 'file'));
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function listPosts()
    {
        $posts = Post::where('id_user',WishesFountain::getCurrentUser()['id'])->get();
        
        return View::make('dashboard.listposts', compact('posts'));
    }
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function newPost()
    {
        $modules = Module::all();
        return View::make('dashboard.newpost', compact('modules'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function get_submodules($module)
    {
        $modules = Submodule::where('id_module',$module)->get();

        return json_encode($modules);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function saveNewPost(Request $request)
    {
        DB::beginTransaction();

        try{
        
            $doc = $request->file('np_doc');

            $newPost = Post::create([
                'id_module' => $request->input('np_module'),
                'id_submodule' => $request->input('np_submodule'),
                'id_user' => WishesFountain::getCurrentUser()['id'],
                'title' => $request->input('np_title'),
                'description' => $request->input('np_description')
            ]);

            $docName = WishesFountain::wf_makeDocName($newPost['title']).".pdf";

            $urlDoc = $this->urlFilesWF."/".WishesFountain::wf_getPathFileDocument($docName, Module::where('id',$request->input('np_module'))->get()->first()["name"], Submodule::where('id',$request->input('np_submodule'))->get()->first()["name"]);

            $newChapter = Chapter::create([
                'id_post' => $newPost->id,
                'name' => $request->input('np_title'),
                'path_file' => $urlDoc."/".$docName
            ]);
            
            $upload_success = $doc->move($urlDoc, $docName);

        }catch(\Exception $e){
            echo $e;
            DB::rollBack();
            exit;
        }

        DB::commit();

        //return "success"; 
        return redirect('dashboard/mainmenu');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showPost($idPost)
    {
        $post = Post::where('id',$idPost)->get()[0];

        return View::make('dashboard.showpost', compact('post'));
    }
}
