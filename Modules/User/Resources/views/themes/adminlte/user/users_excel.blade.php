<?php  
    use Modules\User\Entities\User;
    use Spatie\Permission\Models\Role; 
?>
<table id="data-table" class="table table-striped table-hover">
    <thead>
    <tr>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            ល.រ
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            សាខា
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            លេខកូដមន្រ្តីឥណទាន
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            ឈ្មោះ
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            អ៊ីមែល
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            លេខទូរស័ព្ទ
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            អាស័យដ្ឋាន
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            ភេទ
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            តួនាទី
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            កាលបរិច្ឆេទ
        </th>
        <th style="font-size:10px;font-family: 'Khmer OS Content';text-align:center;vertical-align: middle;border: 2px solid #00000085 !important;width:100px !important;">
            ស្ថានភាព
        </th>
    </tr>
    </thead>
    <tbody>
        <?php $i=1; ?>
    @foreach($data as $k=>$key)
        <tr>
            <td style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:50px;"> {{ $i++ }}</td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{ $key->branch }}</span>
            </td>          
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{ $key->staff_code }}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{ $key->username }}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{ $key->email }}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{ $key->phone }}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{ $key->address }}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{ $key->gender }}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
            <?php 
                $user = User::find($key->id);
                $roles = Role::all();
                $selected_roles = $user->roles->map(function ($item) {
                    return $item->name;
                })->toArray();
                foreach($selected_roles as $rol){
                    echo $rol;
                }
            ?>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>{{ $key->created_at }}</span>
            </td>
            <td class="" style="font-size:10px;font-family: 'Khmer OS Content';text-align:left;vertical-align: middle;border: 2px solid #00000085 !important;width:100px;">
                <span>@if($key->status==0) ស្ថានភាព @else ឈប់សម្រាក @endif</span>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
        