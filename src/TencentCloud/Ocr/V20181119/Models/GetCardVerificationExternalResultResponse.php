<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Ocr\V20181119\Models;
use TencentCloud\Common\AbstractModel;

/**
 * GetCardVerificationExternalResult response structure.
 *
 * @method string getStatus() Obtain Verification status. Valid values: 
PROCESSING
ABNORMAL
COMPLETED
 * @method void setStatus(string $Status) Set Verification status. Valid values: 
PROCESSING
ABNORMAL
COMPLETED
 * @method array getWarnInfo() Obtain Anti-counterfeiting information. 
- ScreenshotSuspected: The image is a screenshot.
- RetakeSuspected: The image is taken from another screen.
- PaperCopy: The image is a black and white, or color photocopy.
- FakeSuspected: The image of the card, or the information on the card has been edited or altered.
- PoorImageQuality: The image is bad quality.
- InformationVerificationFailed: Information verification failed based on OCR recognition results
- TooManyCards: Multiple cards present in the frame.
- IncompleteCard: Captured document is incomplete.
- OtherWarning: Document's authenticity is not verified for various reasons.

Note: This field may return null, indicating that no valid values can be obtained.
 * @method void setWarnInfo(array $WarnInfo) Set Anti-counterfeiting information. 
- ScreenshotSuspected: The image is a screenshot.
- RetakeSuspected: The image is taken from another screen.
- PaperCopy: The image is a black and white, or color photocopy.
- FakeSuspected: The image of the card, or the information on the card has been edited or altered.
- PoorImageQuality: The image is bad quality.
- InformationVerificationFailed: Information verification failed based on OCR recognition results
- TooManyCards: Multiple cards present in the frame.
- IncompleteCard: Captured document is incomplete.
- OtherWarning: Document's authenticity is not verified for various reasons.

Note: This field may return null, indicating that no valid values can be obtained.
 * @method array getWarnCardInfos() Obtain Card Warning Information

-9101 Alarm for covered certificate
-9102 Alarm for photocopied certificate
-9103 Alarm for photographed certificate
-9104 Alarm for tamper certificate
-9107 Alarm for reflective certificate
-9108 Alarm for blurry certificate 
 * @method void setWarnCardInfos(array $WarnCardInfos) Set Card Warning Information

-9101 Alarm for covered certificate
-9102 Alarm for photocopied certificate
-9103 Alarm for photographed certificate
-9104 Alarm for tamper certificate
-9107 Alarm for reflective certificate
-9108 Alarm for blurry certificate 
 * @method string getNationality() Obtain Country or region of the document.
Note: This field may return null, indicating that no valid values can be obtained.
 * @method void setNationality(string $Nationality) Set Country or region of the document.
Note: This field may return null, indicating that no valid values can be obtained.
 * @method GeneralCard getCardInfo() Obtain Front-side document recognition results. 
Note: This field may return null, indicating that no valid values can be obtained.
 * @method void setCardInfo(GeneralCard $CardInfo) Set Front-side document recognition results. 
Note: This field may return null, indicating that no valid values can be obtained.
 * @method GeneralCard getBackCardInfo() Obtain Back-side document recognition results.
Note: This field may return null, indicating that no valid values can be obtained.
 * @method void setBackCardInfo(GeneralCard $BackCardInfo) Set Back-side document recognition results.
Note: This field may return null, indicating that no valid values can be obtained.
 * @method string getCardVerificationToken() Obtain The token passed in the input parameters.
 * @method void setCardVerificationToken(string $CardVerificationToken) Set The token passed in the input parameters.
 * @method string getHeadImageBase64() Obtain Base64-encoded head image from the document. If ReturnHeadImage was set to false or not provided in the request, this field returns an empty string. If ReturnHeadImage was set to true and this field returns an empty string, indicating a failure to extract the head image extraction failed. Please check the input document photo.
 * @method void setHeadImageBase64(string $HeadImageBase64) Set Base64-encoded head image from the document. If ReturnHeadImage was set to false or not provided in the request, this field returns an empty string. If ReturnHeadImage was set to true and this field returns an empty string, indicating a failure to extract the head image extraction failed. Please check the input document photo.
 * @method string getRequestId() Obtain The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
 * @method void setRequestId(string $RequestId) Set The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
 */
class GetCardVerificationExternalResultResponse extends AbstractModel
{
    /**
     * @var string Verification status. Valid values: 
PROCESSING
ABNORMAL
COMPLETED
     */
    public $Status;

    /**
     * @var array Anti-counterfeiting information. 
- ScreenshotSuspected: The image is a screenshot.
- RetakeSuspected: The image is taken from another screen.
- PaperCopy: The image is a black and white, or color photocopy.
- FakeSuspected: The image of the card, or the information on the card has been edited or altered.
- PoorImageQuality: The image is bad quality.
- InformationVerificationFailed: Information verification failed based on OCR recognition results
- TooManyCards: Multiple cards present in the frame.
- IncompleteCard: Captured document is incomplete.
- OtherWarning: Document's authenticity is not verified for various reasons.

Note: This field may return null, indicating that no valid values can be obtained.
     */
    public $WarnInfo;

    /**
     * @var array Card Warning Information

-9101 Alarm for covered certificate
-9102 Alarm for photocopied certificate
-9103 Alarm for photographed certificate
-9104 Alarm for tamper certificate
-9107 Alarm for reflective certificate
-9108 Alarm for blurry certificate 
     */
    public $WarnCardInfos;

    /**
     * @var string Country or region of the document.
Note: This field may return null, indicating that no valid values can be obtained.
     * @deprecated
     */
    public $Nationality;

    /**
     * @var GeneralCard Front-side document recognition results. 
Note: This field may return null, indicating that no valid values can be obtained.
     */
    public $CardInfo;

    /**
     * @var GeneralCard Back-side document recognition results.
Note: This field may return null, indicating that no valid values can be obtained.
     */
    public $BackCardInfo;

    /**
     * @var string The token passed in the input parameters.
     */
    public $CardVerificationToken;

    /**
     * @var string Base64-encoded head image from the document. If ReturnHeadImage was set to false or not provided in the request, this field returns an empty string. If ReturnHeadImage was set to true and this field returns an empty string, indicating a failure to extract the head image extraction failed. Please check the input document photo.
     */
    public $HeadImageBase64;

    /**
     * @var string The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
     */
    public $RequestId;

    /**
     * @param string $Status Verification status. Valid values: 
PROCESSING
ABNORMAL
COMPLETED
     * @param array $WarnInfo Anti-counterfeiting information. 
- ScreenshotSuspected: The image is a screenshot.
- RetakeSuspected: The image is taken from another screen.
- PaperCopy: The image is a black and white, or color photocopy.
- FakeSuspected: The image of the card, or the information on the card has been edited or altered.
- PoorImageQuality: The image is bad quality.
- InformationVerificationFailed: Information verification failed based on OCR recognition results
- TooManyCards: Multiple cards present in the frame.
- IncompleteCard: Captured document is incomplete.
- OtherWarning: Document's authenticity is not verified for various reasons.

Note: This field may return null, indicating that no valid values can be obtained.
     * @param array $WarnCardInfos Card Warning Information

-9101 Alarm for covered certificate
-9102 Alarm for photocopied certificate
-9103 Alarm for photographed certificate
-9104 Alarm for tamper certificate
-9107 Alarm for reflective certificate
-9108 Alarm for blurry certificate 
     * @param string $Nationality Country or region of the document.
Note: This field may return null, indicating that no valid values can be obtained.
     * @param GeneralCard $CardInfo Front-side document recognition results. 
Note: This field may return null, indicating that no valid values can be obtained.
     * @param GeneralCard $BackCardInfo Back-side document recognition results.
Note: This field may return null, indicating that no valid values can be obtained.
     * @param string $CardVerificationToken The token passed in the input parameters.
     * @param string $HeadImageBase64 Base64-encoded head image from the document. If ReturnHeadImage was set to false or not provided in the request, this field returns an empty string. If ReturnHeadImage was set to true and this field returns an empty string, indicating a failure to extract the head image extraction failed. Please check the input document photo.
     * @param string $RequestId The unique request ID, generated by the server, will be returned for every request (if the request fails to reach the server for other reasons, the request will not obtain a RequestId). RequestId is required for locating a problem.
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("WarnInfo",$param) and $param["WarnInfo"] !== null) {
            $this->WarnInfo = $param["WarnInfo"];
        }

        if (array_key_exists("WarnCardInfos",$param) and $param["WarnCardInfos"] !== null) {
            $this->WarnCardInfos = $param["WarnCardInfos"];
        }

        if (array_key_exists("Nationality",$param) and $param["Nationality"] !== null) {
            $this->Nationality = $param["Nationality"];
        }

        if (array_key_exists("CardInfo",$param) and $param["CardInfo"] !== null) {
            $this->CardInfo = new GeneralCard();
            $this->CardInfo->deserialize($param["CardInfo"]);
        }

        if (array_key_exists("BackCardInfo",$param) and $param["BackCardInfo"] !== null) {
            $this->BackCardInfo = new GeneralCard();
            $this->BackCardInfo->deserialize($param["BackCardInfo"]);
        }

        if (array_key_exists("CardVerificationToken",$param) and $param["CardVerificationToken"] !== null) {
            $this->CardVerificationToken = $param["CardVerificationToken"];
        }

        if (array_key_exists("HeadImageBase64",$param) and $param["HeadImageBase64"] !== null) {
            $this->HeadImageBase64 = $param["HeadImageBase64"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
