{include file="sections/header.tpl"}

<div class="row">
    <div class="col-sm-12 col-md-12">
        <div class="panel panel-primary panel-hovered panel-stacked mb30">
            <div class="panel-heading">{Lang::T('SSL Wireless SMS Gateway')}</div>
            <div class="panel-body">
                <form class="form-horizontal" method="post" role="form" action="{$_url}plugin/sslwireless_settings">
                    <div class="form-group">
                        <label class="col-md-2 control-label">{Lang::T('Status')}</label>
                        <div class="col-md-6">
                            <select name="sslwireless_status" id="sslwireless_status" class="form-control">
                                <option value="0" {if $sslwireless_status == '0'}selected="selected"{/if}>{Lang::T('Disabled')}</option>
                                <option value="1" {if $sslwireless_status == '1'}selected="selected"{/if}>{Lang::T('Enabled')}</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="col-md-2 control-label">{Lang::T('API Token')}</label>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="sslwireless_api_token" name="sslwireless_api_token" value="{$sslwireless_api_token}" required>
                        </div>
                        <p class="help-block col-md-4">{Lang::T('Your ISMS Plus API token')}</p>
                    </div>

                    <div class="form-group">
                        <label class="col-md-2 control-label">{Lang::T('Sender ID (SID)')}</label>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="sslwireless_sid" name="sslwireless_sid" value="{$sslwireless_sid}" required>
                        </div>
                        <p class="help-block col-md-4">{Lang::T('Your registered Sender ID')}</p>
                    </div>

                    <div class="form-group">
                        <div class="col-lg-offset-2 col-lg-10">
                            <button class="btn btn-primary" type="submit" name="save_settings" value="save_settings">{Lang::T('Save Changes')}</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-lg-offset-2 col-lg-10 help-block">
                            <strong>Note:</strong> Make sure to leave the main SMS Server URL empty in <em>Settings &gt; App &gt; SMS Notification</em> if you only want to use this SSL Wireless plugin to send SMS.
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{include file="sections/footer.tpl"}
