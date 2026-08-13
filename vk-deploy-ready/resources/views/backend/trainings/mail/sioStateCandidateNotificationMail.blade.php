<div>
                        <!-- <p><b> यह ईमेल HoG (प्रशिक्षण) के अनुमोदन से भेजा गया है |<br>This mail is being sent with the approval of HOG(Training).</b></p>
                         -->
                        <p>महोदय/महोदया,</p>
                        <p>Sir/Madam,</p>

                      <p>आपको सूचित किया जाता है कि निम्नलिखित अधिकारी(यों) का प्रशिक्षण नामांकन अनुरोध आपके प्रभाग/राज्य द्वारा प्रशिक्षण प्रभाग, एनआईसी मुख्यालय को भेज दिया गया है|</p>
                        <p>This is to inform you that the training nomination request of the following officer(s) has been forwarded by your division/state to the Training Division, NIC HQ. </p>
                          <table  border="1" cellspacing="0" cellpadding="5">
                            <tr>
                            <th>Sr.no</th>
                            <th>Officer Name</th>
                            <th>Training Details</th>
                            </tr>
                    
                              @foreach($userData as $key => $user)
                              <tr>
                              <td>{{$loop->iteration}}</td>
                              <td>{{$user['username']}},({{$user['emp_code']}})</td>
                              <td>{{$user['training_name']}},{{$user['training_name']}},({{$user['training_duration']}})</td>
                              </tr>
                              @endforeach
                           
                          </table>
                        <hr>
                        <p>सादर / Regards,</p>
                       <p> प्रशिक्षण प्रभाग एनआईसी, मुख्यालय दिल्ली/ Training Division NIC, HQ Delhi</p>
            
            <!-- <p>राष्ट्रीय सूचना-विज्ञान केंद्र / National Informatics Centre</p>
            <p>इलेक्ट्रॉनिकी और सूचना प्रौद्योगिकी मंत्रालय / Ministry of Electronics and Information Technology</p>
            <p>ए-ब्लॉक, केंद्रीय सरकार कार्यालय परिसर, लोधी रोड, नई दिल्ली-110003 भारत</p>
            <p>A-Block, Central Government Office Complex, Lodi Road, New Delhi-110003 India</p>
            <br> -->
            <!-- <p>Vidyakosh Portal</p> -->
            <br>
                    </div>