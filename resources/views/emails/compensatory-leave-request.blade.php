@extends('emailtemplate.main')
@section('heading')
    <p style="font-size: 28px; line-height: 1.2; text-align: center; word-break: break-word; mso-line-height-alt: 34px; margin: 0;"><span style="font-size: 28px;"><strong>
                                                        <span style="font-size: 28px;">Compensatory Leave Request</span>
                                                    </strong></span><br/>
    </p>
@endsection
@section('subheading')
    <div style="font-size: 12px; line-height: 1.5; color: #555555; font-family: Montserrat, Trebuchet MS, Lucida Grande, Lucida Sans Unicode, Lucida Sans, Tahoma, sans-serif; mso-line-height-alt: 18px;">
        <h4>Hi {{$user->name}},</h4>
        <p style="font-size: 14px; line-height: 1.5; text-align: center; word-break: break-word;
                                             mso-line-height-alt: 21px; margin: 0;">Employee {{$employee->firstName}}{{$employee->middleName}} {{$employee->lastName}} with staff id {{$employee->staffId_prefix}}-{{$employee->staffId}} has submitted a record for compensatory off request for the period @if($leave->durationType == "single" ) {{\Carbon\Carbon::parse($leave->workedDate)->toFormattedDateString()}}  @else {{\Carbon\Carbon::parse($leave->fromDate)->toFormattedDateString()}}  -  to - {{\Carbon\Carbon::parse($leave->toDate)->toFormattedDateString()}}. @endif  
           <br/>

        </p>
    </div>
@endsection

@section('content')
    <p style="font-size: 14px; line-height: 1.5; text-align: center; word-break: break-word; mso-line-height-alt: 21px; margin: 0;">
        Work Title : <span style="color: #000080;"><strong> {{$leave->workedTitle}}</strong></span><span style="color: #a8bf6f; font-size: 14px;">
                                                    <strong><br/></strong></span>
    </p><br>
    <p style="font-size: 14px; line-height: 1.5; text-align: center; word-break: break-word; mso-line-height-alt: 21px; margin: 0;">
        Work Duration : <span style="color: #000080;"><strong>@if($leave->durationType == "single" ) {{\Carbon\Carbon::parse($leave->workedDate)->toFormattedDateString()}} @else {{$leave->fromDate}}  - {{$leave->toDate}}  @endif</strong></span><span style="color: #a8bf6f; font-size: 14px;">
                                                    <strong><br/></strong></span>
    </p><br>
    @if($leave->assignedPerson)
    <p style="font-size: 14px; line-height: 1.5; text-align: center; word-break: break-word; mso-line-height-alt: 21px; margin: 0;">
        Work Assigned By : <span style="color: #000080;"><strong> 
        {{$leave->assignedPerson->prefix}}{{$leave->assignedPerson->firstName}}@if($leave->assignedPerson->middleName)&nbsp;{{$leave->assignedPerson->middleName}} @endif @if($leave->assignedPerson->lastName)&nbsp;{{$leave->assignedPerson->lastName}} @endif 
        </strong></span><span style="color: #a8bf6f; font-size: 14px;">
                                                    <strong><br/></strong></span>
    </p><br>
    @endif
    @if($leave->document != null & $leave->document != 0)
    <p style="font-size: 14px; line-height: 1.5; text-align: center; word-break: break-word; mso-line-height-alt: 21px; margin: 0;">
       Supporting Doc : <span style="color: #000080;"><strong> <a href="{{asset($leave->document)}}">View Doc</a></strong></span><span style="color: #a8bf6f; font-size: 14px;">
                                                    <strong><br/></strong></span>
    </p><br>
    @endif
    @if($leave->reason)
    <p style="font-size: 14px; line-height: 1.5; text-align: center; word-break: break-word; mso-line-height-alt: 21px; margin: 0;">
        Reason : <span style="color: #000080;"><strong> {{$leave->reason}}</strong></span><span style="color: #a8bf6f; font-size: 14px;">
                                                    <strong><br/></strong></span>
    </p>
    @endif
@endsection

@section('button')
    <div style="text-decoration:none;display:inline-block;color:#ffffff;background-color:#211f53;border-radius:4px;-webkit-border-radius:4px;-moz-border-radius:4px;width:auto; width:auto;;border-top:1px solid #211f53;border-right:1px solid #211f53;border-bottom:1px solid #211f53;border-left:1px solid #211f53;padding-top:15px;padding-bottom:15px;font-family:Montserrat, Trebuchet MS, Lucida Grande, Lucida Sans Unicode, Lucida Sans, Tahoma, sans-serif;text-align:center;mso-border-alt:none;word-break:keep-all;">
     <span style="padding-left:15px;padding-right:15px;font-size:16px;display:inline-block;">
     <span style="font-size: 16px; line-height: 2; word-break: break-word; mso-line-height-alt: 32px;"><a href="{{url('leave_approver/change-status/'.$leave->id.'/'.$leave->id.'?status=approved')}}" style="color: white">View</a></span><br>
     </span>
    </div>
    @endsection


