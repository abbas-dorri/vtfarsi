<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Vtiger_SocialMessageAjax_Action extends Vtiger_Mass_Action {

	public function checkPermission(Vtiger_Request $request) {
		$request->validateWriteAccess();
	}

	public function process(Vtiger_Request $request) {
		$sourceModule = $request->get('source_module');
		$recordIds = $this->getRecordsListFromRequest($request);
		$phoneFieldList = $request->get('fields');
		$message = trim($request->get('message'));

		$recipients = array();
		$processedRecordIds = array();

		if (!empty($recordIds) && is_array($recordIds) && !empty($phoneFieldList) && !empty($message)) {
			foreach ($recordIds as $recordId) {
				$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $sourceModule);
				$numberSelected = false;
				foreach ($phoneFieldList as $fieldName) {
					$fieldValue = $recordModel->get($fieldName);
					if (!empty($fieldValue)) {
						$normalized = $this->normalizeIranNumber($fieldValue);
						if (!empty($normalized)) {
							$recipients[] = $normalized;
							$numberSelected = true;
						}
					}
				}
				if ($numberSelected) {
					$processedRecordIds[] = $recordId;
				}
			}
		}

		$response = new Vtiger_Response();

		if (empty($recipients)) {
			$response->setError(400, 'No recipients');
			$response->emit();
			return;
		}

		try {
			list($status, $body) = $this->sendToInboxinoApi($recipients, $message);
			$response->setResult(array(
				'success' => $status,
				'body' => $body,
				'count' => count($recipients)
			));
		} catch (Exception $e) {
			$response->setError(500, $e->getMessage());
		}

		$response->emit();
	}

	private function normalizeIranNumber($rawNumber) {
		$number = preg_replace('/\D+/', '', $rawNumber);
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
		return '+' . $number;
	}

	private function sendToInboxinoApi(array $recipients, $message) {
		$url = 'https://back.inboxino.com/api/access-api/message/send';
		$authorizationToken = 'inbox-tk.2zvg68M6U3fzAEzge5BKyX9vlQl65KvsUqVwTkinYahCHtfp3DwjaRzIUvzO1ahp68ikEP7YCfxFKIno';

		$recipientsAssoc = array();
		$index = 1;
		foreach ($recipients as $recipient) {
			$recipientsAssoc[strval($index)] = $recipient;
			$index++;
		}

		$payload = array(
			"messages" => array(
				array(
					"message_type" => "message",
					"attachment_file" => "",
					"origin_file_name" => "",
					"message" => $message
				)
			),
			"with_country_code" => "0",
			"type" => "notification",
			"recipients" => $recipientsAssoc,
			"setting" => array(
				"expire_minutes" => "5"
			),
			"platforms" => array(
				"eitaa"
			)
		);

		$jsonData = json_encode($payload);

		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
		curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
			'Accept: application/json',
			'Content-Type: application/json',
			'Authorization: Bearer ' . $authorizationToken,
		));

		$response = curl_exec($ch);
		if (curl_errno($ch)) {
			$err = curl_error($ch);
			curl_close($ch);
			throw new Exception('cURL Error: ' . $err);
		}
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		return array($httpCode >= 200 && $httpCode < 300, $response);
	}
} 