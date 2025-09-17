<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

//Same as Accounts Detail View
class Contacts_DetailView_Model extends Vtiger_DetailView_Model {
	public function getDetailViewLinks($linkParams) {
		$linkModelList = parent::getDetailViewLinks($linkParams);

		$recordModel = $this->getRecord();

		$mobile = '';
		if ($recordModel) {
			$candidateFieldNames = array('mobile', 'phone', 'homephone', 'otherphone', 'whatsapp');
			foreach ($candidateFieldNames as $fieldName) {
				$value = $recordModel->get($fieldName);
				if (!empty($value)) {
					$mobile = $value;
					break;
				}
			}
		}

		if (!empty($mobile)) {
			$number = preg_replace('/\D+/', '', $mobile);
			if (strpos($number, '0098') === 0) {
				$number = substr($number, 4);
			}
			if (strpos($number, '098') === 0) {
				$number = substr($number, 3);
			}
			if (strpos($number, '+98') === 0) {
				$number = substr($number, 3);
			}
			if (strpos($number, '98') !== 0) {
				if (strpos($number, '0') === 0) {
					$number = '98' . substr($number, 1);
				} else {
					$number = '98' . $number;
				}
			}

			$waUrl = "https://wa.me/{$number}";

			$customLink = array(
				'linktype' => 'DETAILVIEWBASIC',
				'linklabel' => 'LBL_OPEN_WHATSAPP',
				'linkurl' => "javascript:window.open('{$waUrl}','_blank')",
				'linkicon' => ''
			);
			$linkModelList['DETAILVIEWBASIC'][] = Vtiger_Link_Model::getInstanceFromValues($customLink);
		}

		// Add Telegram/Social Message link
		$socialLink = array(
			'linktype' => 'DETAILVIEWBASIC',
			'linklabel' => 'ارسال پیام در تلگرام',
			'linkurl' => 'javascript:Vtiger_Detail_Js.getInstance().sendSMSAction("index.php?module='.$this->getModule()->getName().'&view=MassActionAjax&mode=showSendSocialMessageForm");',
			'linkicon' => ''
		);
		$linkModelList['DETAILVIEWBASIC'][] = Vtiger_Link_Model::getInstanceFromValues($socialLink);

		return $linkModelList;
	}
}
