@extends('emailtemplate.main')
@section('heading')
    <p style="font-size: 28px; line-height: 1.2; text-align: center; word-break: break-word; mso-line-height-alt: 34px; margin: 0;"><span style="font-size: 28px;"><strong>
                                                        <span style="font-size: 28px;">WFH Request</span>
                                                    </strong></span><br/>
    </p>
@endsection
@section('subheading')
    <div style="font-size: 12px; line-height: 1.5; color: #555555; font-family: Montserrat, Trebuchet MS, Lucida Grande, Lucida Sans Unicode, Lucida Sans, Tahoma, sans-serif; mso-line-height-alt: 18px;">
        <p style="font-size: 14px; line-height: 1.5; text-align: center; word-break: break-word;
                                             mso-line-height-alt: 21px; margin: 0;">EMP-{{$user->id}},{{$user->first_name.' '.$user->middle_name.' '.$user->last_name.' '}} has applied for WFH from {{\Carbon\Carbon::parse($from)->toFormattedDateString()}} to {{\Carbon\Carbon::parse($end)->toFormattedDateString()}}.<br/>
            Reason : <span style="color: #000080;"><strong> {{$notes}}</strong></span><span style="color: #a8bf6f; font-size: 14px;">
                                                    <strong><br/></strong></span>
        </p>
    </div>
@endsection

@section('button')
    <div style="text-decoration:none;display:inline-block;color:#ffffff;background-color:#211f53;border-radius:4px;-webkit-border-radius:4px;-moz-border-radius:4px;width:auto; width:auto;;border-top:1px solid #211f53;border-right:1px solid #211f53;border-bottom:1px solid #211f53;border-left:1px solid #211f53;padding-top:15px;padding-bottom:15px;font-family:Montserrat, Trebuchet MS, Lucida Grande, Lucida Sans Unicode, Lucida Sans, Tahoma, sans-serif;text-align:center;mso-border-alt:none;word-break:keep-all;">
     <span style="padding-left:15px;padding-right:15px;font-size:16px;display:inline-block;">
     <span style="font-size: 16px; line-height: 2; word-break: break-word; mso-line-height-alt: 32px;"><a href="{{url('admin/change-wfh-status/'.$wfh->id.'?status=applied')}}" style="color: white">Approve WFH  request.</a></span><br>
     </span>
    </div>
@endsection
@section('buttonone')
    <div style="text-decoration:none;display:inline-block;color:#ffffff;background-color:#211f53;border-radius:4px;-webkit-border-radius:4px;-moz-border-radius:4px;width:auto; width:auto;;border-top:1px solid #211f53;border-right:1px solid #211f53;border-bottom:1px solid #211f53;border-left:1px solid #211f53;padding-top:15px;padding-bottom:15px;font-family:Montserrat, Trebuchet MS, Lucida Grande, Lucida Sans Unicode, Lucida Sans, Tahoma, sans-serif;text-align:center;mso-border-alt:none;word-break:keep-all;">
 <span style="padding-left:15px;padding-right:15px;font-size:16px;display:inline-block;">
 <span style="font-size: 16px; line-height: 2; word-break: break-word; mso-line-height-alt: 32px;"><a href="{{url('admin/change-wfh-status/'.$wfh->id.'?status=cancelled')}}" style="color: white">Decline the request if any reason found.</a></span>
   </span>
    </div>
@endsection

