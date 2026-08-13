<!DOCTYPE html>
<html>
    <head>
        <title>Agenda PDF</title>
        <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
        <script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
        <style>
            .deptLogo{
                height: 50px;
                width: 177px;
                float: left;
                text-align: left;
            }
            .digitalIndLogo{
                height: 100px;
                width: 200px;
                float: right;
                text-align: right;
            }
            .ashokLogo{
                height: 150px;
                width: 80px;
                margin: auto;
                display: table;
            }
            .font-14{
                font-size: 14px;
            }
            .font-11{
                font-size: 11px;
                line-height: 2.5;
            }
            
        </style>
    </head>
    <body>

        <div class="headerLogo" style="width:100%; float: left; clear: both">
            <img src="<?php echo url('/assets/images/'.$deptLogo) ?>" style="margin-top:10px;width: 130px;float: left;">
            <img src="{{ url('/images/ashok.png') }}" style="height: 80px;margin-left: 330px;">
            <img src="{{ url('/images/digital-india-logo.png') }}" style="width: 130px;float: right;">
        </div>

        <div class="govtcontent" style="width: 200px; margin: 15px auto; display: inline; text-align: center;">
            <p style="text-align: center;font-size: 14px">Government of India </p>
            <p style="text-align: center;font-size: 14px">Ministry of Electronics & Information Technology </p>
            <p style="text-align: center;font-size: 14px">National Informatics Centre</p>
            <p style="text-align: center;font-size: 14px">Training Division</p>
        </div>
        

        <div class="contentDIv" style="width:100%; float: left; clear: both">
           
            <div class="row font-11">
                <div class="col-lg-12 mt-2">
                <?php $cnt = 1; ?>
                @foreach($agenda as $date => $agendaData)
                <p>Day {{$cnt}} (<?php echo date("d-m-Y", strtotime($date)) ?>)</p>
                <table class="table mb-2">
                    <thead>
                        <tr>
                            <td>Sr No.</td>
                            <td>From</td>
                            <td>To</td>
                            <td>Title</td>
                            <td>Speaker</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        foreach ($agendaData as $key => $value) {
                            ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $value['session_duration_from']; ?></td>
                                <td><?php echo $value['session_duration_to']; ?></td>
                                <td><?php echo $value['title']; ?></td>
                                <td><?php echo $value['speaker']; ?></td>
                            </tr>
                            <?php
                            $i = $i + 1;
                        }
                        ?>
                    </tbody>
                </table>
                <?php $cnt = $cnt + 1; ?>
                @endforeach
                </div>
            </div>
        </div>    
        
    </body>
</html>