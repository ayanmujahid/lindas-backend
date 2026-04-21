<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Menuitem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Http\Resources\MenuResource;
use App\Repositories\{ListRepository, FileRepository};

class MenuController extends Controller
{
    protected $listRep;
    protected $file;
    public function __construct(ListRepository $listRep, FileRepository $file)
    {
        $this->listRep = $listRep;
        $this->file = $file;
        $this->listRep->bindModel(Menu::class);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Gate::authorize('viewAny',Menu::class);
        $query = $this->listRep->listFilteredQuery(['title', 'priority', 'category_id', 'is_active', 'uri'])
        ->select('menus.*');

        if(isset($_GET['perpage'])&&intval($_GET['perpage'])>0){
            $query=$query->paginate($_GET['perpage']);
        }else{
            $query=$query->get();
        }
        return MenuResource::collection($query);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
       
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Gate::authorize('create', Menu::class);
        $menu = Menu::create($request->only('title', 'priority', 'category_id', 'is_active', 'uri'));
        if($menu){
            Menuitem::where('menu_id', $menu->id)->delete();
            if($request->menu_items){
                $items = json_decode($request->menu_items);
                foreach($items as $item){
                    Menuitem::create([
                        'menu_id' => $menu->id,
                        'category_id' => $item->category_id,
                        'priority' => $item->priority,
                    ]);
                }
            }
        }
        return new MenuResource($menu);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Menu  $menu
     * @return \Illuminate\Http\Response
     */
    public function show(Menu $menu)
    {
        // Gate::authorize('view', $menu);
        return new MenuResource($menu);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Menu  $menu
     * @return \Illuminate\Http\Response
     */
    public function edit(Menu $menu)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Menu  $menu
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Menu $menu)
    {
        // Gate::authorize('update', $menu);
        $update = $menu->update($request->only('title', 'priority', 'category_id', 'is_active', 'uri'));
        
        if($update){
            Menuitem::where('menu_id', $menu->id)->delete();
            if($request->menu_items){
                $items = json_decode($request->menu_items);
                foreach($items as $item){
                    Menuitem::create([
                        'menu_id' => $menu->id,
                        'category_id' => $item->category_id,
                        'priority' => $item->priority,
                    ]);
                }
            }
        }
        return new MenuResource($menu);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Menu  $menu
     * @return \Illuminate\Http\Response
     */
    public function destroy(Menu $menu)
    {
        Menuitem::where('menu_id', $menu->id)->delete();
        $menu->delete();
        return response()->json(null, 204);
    }

    
}
