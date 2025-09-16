<table class="x_wrapper" align="center" bgcolor="#EEEEEE" cellpadding="0" cellspacing="0" width="100%">
    <tbody>
        <tr>
            <td style="padding:30px 0">
                <table class="x_row" align="center" bgcolor="#F8F8F8" cellpadding="0" cellspacing="0">
                    <tbody>
                        <tr>
                            <td class="x_spacer" height="80" style="font-size:80px; line-height:80px">&nbsp;</td>
                        </tr>
                        <tr>
                            <th class="x_column x_sans-serif" width="640" style="padding-left:30px; padding-right:30px; font-weight:400; text-align:left">
                                <div class="x_serif" style="color:#1F2225; font-size:28px; font-weight:700; line-height:50px; margin-bottom:30px">Hi {{ $data['user_name'] }},</div>
                                <div style="color:#969AA1; font-size:18px; line-height:28px; margin-bottom:20px">Thanks for signing up on <span data-markjs="true" class="markurdzub1bg" data-ogac="" data-ogab="" data-ogsc="" data-ogsb="" style="background-color: rgb(255, 241, 0); color: black;">the Purpose Centre Portal</span>!</div>
                                <br>
                                <a href="{{ $data['reset_url'] }}" >Click to Reset your Password:</a>
                                <br>
                                <br>
                                If the link didn't work, please copy the link below and paste in your browser: <br>
                                {{ $data['reset_url'] }}
                                <br>
                                <br>
                                <a href="{{ $data['callback'] }}" >Click to Visit Portal:</a>

                                <div style="color:#969AA1; font-size:13px; margin-top:40px"><strong>DISCLAIMER:</strong> The information contained in or accompanying this e-mail is intended for the use of the stated recipient only. It may contain confidential, proprietary or legally privileged information. No confidentiality or privilege is waived or lost by any mistransmission. If you receive this message in error, please immediately delete it and all copies of it from your system, destroy any hard copies of it and notify <a href="mailto:{{ $data['company_email'] }}?Subject=GHOST%20MAIL" target="_blank" rel="noopener noreferrer" data-auth="NotApplicable" style="color:#969AA1; text-decoration:none">Purpose Centre</a>. You must not, directly or indirectly, use, disclose, distribute, print, or copy any part of this message if you are not the intended recipient. Any views or opinions presented herein are solely those of the author and do not necessarily represent those of Purpose Centre. </div>
                                <div style="color:#969AA1; font-size:13px; margin-top:40px; text-align:center">This is a computer-generated email. Do not reply to it</div>
                            </th>
                        </tr>
                        <tr>
                            <td class="x_spacer" height="80" style="font-size:80px; line-height:80px">&nbsp;</td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </tbody>
</table>