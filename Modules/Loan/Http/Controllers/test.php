 <?php 
        $length   = $request->get("pageLength");
        $shop_today        = $request->input('shop_today');
        $shop              = $request->input('shop');
        $delivery_status   = $request->input('delivery_status');
        $status   = $request->input('payment_status');

        $date              = date('Y-m-d', strtotime($request->input('current_date')));
        $currentDate       = Carbon::now()->format('Y-m-d');
        $currentDate_shop  = date('Y-m-d', strtotime($request->input('current_date')));//$date ? $date : $currentDate;
        $branch   = Auth::user()->branch_id;
        $start_date            = date('Y-m-d', strtotime($request->input('start_date')));
        $end_date              = date('Y-m-d', strtotime($request->input('end_date')));

        $DeliveryModel     = DeliveryModel::
                            with('get_user','get_service','get_zone','get_customer','get_delivery','get_branch')
                            ->where('status',1)
                            ->whereIn('booking',[1,4])
                            ->when($shop_today, function ($query) use ($shop_today) {
                                $query->where('customer_id', $shop_today);
                            })
                            ->when($shop, function ($query) use ($shop) {
                                $query->where('customer_id', $shop);
                            })
                            ->when($currentDate_shop, function ($query) use ($currentDate_shop) {
                                $query->whereDate('date', $currentDate_shop);
                            })
                            ->when($delivery_status, function ($query) use ($delivery_status) {

                                if($delivery_status == 1){
                                    $query->where('delivery_status',1)
                                    ->where('delivery_by','!=',null);//progress
                                }
                                if($delivery_status == 3){
                                    $query->where('delivery_status',0);//complete
                                }
                                if($delivery_status == 2){
                                    $query->where('delivery_status',1)
                                    ->where('delivery_by','=',null);//progress
                                }
                            })
                            ->when($status, function ($query) use ($status) {

                                if ($status != 0) {
                                    if($status == 1){
                                        $query->where('payment_shop_by', '!=', null);
                                    }
                                    if($status == 2){
                                        $query->where('payment_shop_by', null);
                                    }
                                }
                            })
                            ->when($branch, function ($query) use ($branch) {
                                $query->where('branch_id',$branch);
                            })
                            ->when($start_date, function ($query) use ($start_date) {
                                $query->whereDate('date',$start_date);
                            })
                            ->when($end_date, function ($query) use ($end_date) {
                                $query->whereDate('date',$end_date);
                            })
                            ->when($end_date, function ($query) use ($end_date) {
                                $query->whereBetween("complete_date",[$start_date, $end_date]);
                            })
                          
                        
                            ->orderBy('id','desc');
                            //->orderBy('date','desc');


                            // if ($shop_today != 0) {
                            //     $DeliveryModel =  $DeliveryModel->where('customer_id', $shop_today);
                            // }

                            // if ($shop != 0) {
                            //     $DeliveryModel =  $DeliveryModel->where('customer_id', $shop);
                            // }

                            // if ($delivery_status != 0) {
                            //     if($delivery_status == 1){
                            //         $DeliveryModel =  $DeliveryModel->where('delivery_status',1)
                            //                                         ->where('delivery_by','!=',null);//progress
                            //     }
                            //     if($delivery_status == 3){
                            //         $DeliveryModel =  $DeliveryModel->where('delivery_status',0);//complete
                            //     }
                            //     if($delivery_status == 2){
                            //         $DeliveryModel =  $DeliveryModel->where('delivery_status',1)
                            //                                         ->where('delivery_by','=',null);//progress
                            //     }
                            // }

                            // if ($status != 0) {
                            //     if($status == 1){
                            //         $DeliveryModel =  $DeliveryModel->where('payment_shop_by', '!=', null);
                            //     }
                            //     if($status == 2){
                            //         $DeliveryModel =  $DeliveryModel->where('payment_shop_by', null);
                            //     }
                            // }


                            // if ($currentDate_shop != 0) {
                            //     $DeliveryModel =  $DeliveryModel->whereDate('date', $currentDate_shop);
                            // }

                            // if($start_date != 0 && $end_date != 0){
                            //     if($start_date == $end_date){
                            //        // $DeliveryModel = $DeliveryModel->whereBetween($start_date, ['date', 'complete_date']);
                            //         $DeliveryModel = $DeliveryModel->whereDate('date',$start_date);
                            //     }else{
                            //         $DeliveryModel = $DeliveryModel->whereBetween("date",
                            //             array($start_date, $end_date));
                            //     }

                                // if($start_date == $end_date){
                                //     $DeliveryModel = $DeliveryModel->whereDate('complete_date',$start_date);
                                // }else{
                                //     $DeliveryModel = $DeliveryModel->whereBetween("complete_date",
                                //         array($start_date, $end_date));
                                // }

                            // }elseif($start_date != 0 && $end_date == 0 ){
                            //     $DeliveryModel = $DeliveryModel->whereDate('date',$start_date);
                            //     // $DeliveryModel = $DeliveryModel->whereRaw("complete_date = ?",
                            //     //     array($start_date));
                            // }elseif($start_date == 0 && $end_date != 0 ){
                            //     $DeliveryModel = $DeliveryModel->whereDate('complete_date',$end_date);
                            //     // $income = $income->whereRaw("transaction_date = ?",
                            //     //     array($end_date));
                            // }

                            // if($branch != null){
                            //     $DeliveryModel = $DeliveryModel->where('branch_id',$branch);
                            // }

                $DeliveryModel = $DeliveryModel->take($length);

        return DataTables::of($DeliveryModel)
            ->addIndexColumn()
            ->addColumn('date',function ($DeliveryModel){
                $date=date_create($DeliveryModel->date);
                return date_format($date,"d/m/Y");
            })
            ->addColumn('complete_date',function ($DeliveryModel){
               return $DeliveryModel->complete_date ? $DeliveryModel->complete_date : 'N/A';//date_format($date,"d/m/Y");
               // return $DeliveryModel->updated_at->format("d/m/Y");
            })
            ->rawColumns(['date','complete_date'])
            ->make(true);