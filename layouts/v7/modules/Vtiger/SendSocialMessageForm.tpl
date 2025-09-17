{*+**********************************************************************************
* The contents of this file are subject to the vtiger CRM Public License Version 1.1
* ("License"); You may not use this file except in compliance with the License
* The Original Code is: vtiger CRM Open Source
* The Initial Developer of the Original Code is vtiger.
* Portions created by vtiger are Copyright (C) vtiger.
* All Rights Reserved.
************************************************************************************}
{* modules/Vtiger/views/MassActionAjax.php -> showSendSocialMessageForm *}

<div id="sendSocialMessageContainer" class='modal-xs modal-dialog'>
    <div class = "modal-content">
        {assign var=TITLE value="ارسال پیام در تلگرام"}
        {include file="ModalHeader.tpl"|vtemplate_path:$MODULE TITLE=$TITLE}

        <form class="form-horizontal" id="socialMessageForm" method="post" action="index.php">
            <input type="hidden" name="module" value="Vtiger">
            <input type="hidden" name="action" value="SocialMessageAjax">
            <input type="hidden" name="source_module" value="{$SOURCE_MODULE}">
            <input type="hidden" name="viewname" value="{$VIEWNAME}">
            <input type="hidden" name="selected_ids" value='{ZEND_JSON::encode($SELECTED_IDS)}'>
            <input type="hidden" name="excluded_ids" value="{$EXCLUDED_IDS}">
            <input type="hidden" name="search_key" value="{$SEARCH_KEY}">
            <input type="hidden" name="operator" value="{$OPERATOR}">
            <input type="hidden" name="search_value" value="{$ALPHABET_VALUE}">
            <input type="hidden" name="search_params" value='{ZEND_JSON::encode($SEARCH_PARAMS)}'>

            <div class="modal-body">
                <div>
                    <span><strong>{vtranslate('LBL_STEP_1',$MODULE)}</strong></span>
                    &nbsp;:&nbsp;
                    انتخاب شماره برای ارسال پیام تلگرام
                </div>
                <br>
                <div>
                    <div>
                        <select name="fields[]" data-placeholder="{vtranslate('LBL_SELECT_THE_PHONE_NUMBER_FIELDS_TO_SEND',$MODULE)}" data-rule-required="true" multiple class = "select2 form-control">
                            {foreach item=PHONE_FIELD from=$PHONE_FIELDS}
                                {assign var=PHONE_FIELD_NAME value=$PHONE_FIELD->get('name')}
                                <option value="{$PHONE_FIELD_NAME}">
                                    {if !empty($SINGLE_RECORD)}
                                        {assign var=FIELD_VALUE value=$SINGLE_RECORD->get($PHONE_FIELD_NAME)}
                                    {/if}
                                    {vtranslate($PHONE_FIELD->get('label'), $SOURCE_MODULE)}{if !empty($FIELD_VALUE)} ({$FIELD_VALUE}){/if}
                                </option>
                            {/foreach}
                        </select>
                    </div>
                </div>
                <hr>
                <div>
                    <span><strong>{vtranslate('LBL_STEP_2',$MODULE)}</strong></span>
                    &nbsp;:&nbsp;
                    متن پیام تلگرام
                </div>
                <br>
                <textarea class="form-control" data-rule-required="true" name="message" id="message" placeholder="متن پیام"></textarea>
            </div>
            <div>
                <div class="modal-footer">
                    <center>
                        <button class="btn btn-success" type="submit" name="saveButton"><strong>{vtranslate('LBL_SEND', $MODULE)}</strong></button>
                        <a class="cancelLink" type="reset" data-dismiss="modal">{vtranslate('LBL_CANCEL', $MODULE)}</a>
                    </center>
                </div>
            </div>
        </form>
    </div>
</div> 