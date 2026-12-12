{{-- Spam protection: off-screen honeypot + render timestamp (checked by App\Http\Middleware\BlockSpam).
     Off-screen rather than display:none, because smarter bots skip hidden fields. --}}
<div aria-hidden="true" style="position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden;">
    <label for="company_url_{{ $antispamId = uniqid() }}">Firmen-Website (bitte leer lassen)</label>
    <input type="text" name="company_url" id="company_url_{{ $antispamId }}" value="" tabindex="-1" autocomplete="off">
</div>
<input type="hidden" name="_form_ts" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) time()) }}">
