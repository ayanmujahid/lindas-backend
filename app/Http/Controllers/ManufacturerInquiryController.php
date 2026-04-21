<?php

namespace App\Http\Controllers;

use App\Models\ContactManufacturerInquiry;
use Illuminate\Http\Request;
use App\Repositories\ListRepository;
use App\Http\Resources\InquiryResource;
use App\Http\Resources\ContactManufacturerInquiryResource;
use App\Http\Requests\ContactManufacturerInquiryRequest;

class ManufacturerInquiryController extends Controller
{
    protected $listRep;
    public function __construct(ListRepository $listRep)
    {
        $this->listRep = $listRep;
        $this->listRep->bindModel(ContactManufacturerInquiry::class);
    }
    public function index()
    {
        $query = $this->listRep->listFilteredQuery([
            'first_name','last_name', 'phone', 'email', 'message', 'is_read',
        ])
        ->select('contact_manufacturer_inquiries.*');
        if(isset($_GET['from_date'])&&$_GET['from_date']!=''){
            $query = $query->whereDate('inquiries.created_at','>=',date('Y-m-d',strtotime($_GET['from_date'])));
        }
        if(isset($_GET['to_date'])&&$_GET['to_date']!=''){
            $query = $query->whereDate('inquiries.created_at','<=',date('Y-m-d',strtotime($_GET['to_date'])));
        }
        if(isset($_GET['perpage'])&&intval($_GET['perpage'])>0){
            $query=$query->paginate($_GET['perpage']);
        }else{
            $query=$query->get();
        }
        return ContactManufacturerInquiryResource::collection($query);
    }
    public function store(ContactManufacturerInquiryRequest $request)
    {
        $userId = auth()->id();
        $attributes = $request->only(
            'first_name',
            'last_name',
            'email',
            'phone',
            'message',
            'product_name',
            'product_qty',
        );
        $attributes['user_id'] = $userId;
        $contactInquiry = ContactManufacturerInquiry::create($attributes);
        $contactInquiry->save();
        return new ContactManufacturerInquiryResource($contactInquiry);
    }

    public function show(ContactManufacturerInquiry $contactInquiry)
    {
        if($contactInquiry->user_id==auth()->user()->id){
            return new ContactManufacturerInquiryResource($contactInquiry);
        }
    }
    public function update(ContactManufacturerInquiryRequest $request, ContactManufacturerInquiry $contactInquiry)
    {
        if($contactInquiry->user_id==auth()->user()->id){
            $contactInquiry->update($request->only(
                'first_name',
                'last_name',
                'email',
                'phone',
                'message',
                'product_name',
                'product_qty',
            ));
            return new ContactManufacturerInquiryResource($contactInquiry);
        }
    }
    public function destroy(ContactManufacturerInquiry $contactInquiry)
    {
        if($contactInquiry->user_id==auth()->user()->id){
            $contactInquiry->delete();
        }
        return response()->json(null, 204);
    }
}

