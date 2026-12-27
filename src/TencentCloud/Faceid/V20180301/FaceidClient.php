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

namespace TencentCloud\Faceid\V20180301;

use TencentCloud\Common\AbstractClient;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Credential;
use TencentCloud\Faceid\V20180301\Models as Models;

/**
 * @method Models\ApplyLivenessTokenResponse ApplyLivenessToken(Models\ApplyLivenessTokenRequest $req) This API is used to apply for a token before calling the liveness detection service each time. This token is required for initiating the verification process and getting the result after the verification is completed.
 * @method Models\ApplySdkVerificationTokenResponse ApplySdkVerificationToken(Models\ApplySdkVerificationTokenRequest $req) This API is used to apply for a token before calling the eKYC SDK service each time. This token is required for initiating the verification process and getting the result after the verification is completed.
 * @method Models\ApplyWebVerificationBizTokenIntlResponse ApplyWebVerificationBizTokenIntl(Models\ApplyWebVerificationBizTokenIntlRequest $req) Before each call to the Web verification service, you need to call this API to obtain a BizToken and save it for initiating the verification process. After the verification is completed, the BizToken is used to obtain the result information. The BizToken is valid for 10 minutes.
 * @method Models\BankCard2EVerificationResponse BankCard2EVerification(Models\BankCard2EVerificationRequest $req) This API is used to validate the authenticity and consistency of the name and bank card number.
 * @method Models\BankCard4EVerificationResponse BankCard4EVerification(Models\BankCard4EVerificationRequest $req) This API is used to verify the authenticity and consistency of the bank card number, name, ID number, and mobile number for account opening.
 * @method Models\BankCardVerificationResponse BankCardVerification(Models\BankCardVerificationRequest $req) This API is used to verify the authenticity and consistency of the bank card number, name, and ID number of information.
 * @method Models\CheckBankCardInformationResponse CheckBankCardInformation(Models\CheckBankCardInformationRequest $req) Bank card basic information query
 * @method Models\CheckIdCardInformationResponse CheckIdCardInformation(Models\CheckIdCardInformationRequest $req) This API is used to import the ID card portrait side photo, recognize the information on the ID card photo, and compare the name, identity card number, and ID card portrait photo with the ID photo in the authoritative database to verify if they belong to the same person, thereby verifying the authenticity of the identity card information.
 * @method Models\CheckIdNameDateResponse CheckIdNameDate(Models\CheckIdNameDateRequest $req) This API is used to validate the authenticity and consistency of the name, identity card number, and valid period.
 * @method Models\CompareFaceLivenessResponse CompareFaceLiveness(Models\CompareFaceLivenessRequest $req) This API is used to determine whether a video contains a real person and compare the person in the video with a photo for online identity verification. By passing a video and a photo to the API, it first determines whether the video contains a real person. If so, it then determines whether the person in the video and the person in the uploaded photo are the same person, and returns the verification result.
 * @method Models\CreateEKYCWebhookResponse CreateEKYCWebhook(Models\CreateEKYCWebhookRequest $req) This API is used to create an EKYC Webhook configuration.
 * @method Models\CreateUploadUrlResponse CreateUploadUrl(Models\CreateUploadUrlRequest $req) This API is used to generate a temporary `UploadUrl` for uploading resource files (with the `HTTP PUT` method). After resource upload, `ResourceUrl` will be passed to the `TargetAction` API to complete the resource passing (specific fields vary by case). 
The data will be stored in a COS bucket in the region specified by the parameter `Region` for two hours.
 * @method Models\DeleteEKYCWebhookResponse DeleteEKYCWebhook(Models\DeleteEKYCWebhookRequest $req) This API deletes the Webhook configuration.
 * @method Models\DetectAIFakeFacesResponse DetectAIFakeFaces(Models\DetectAIFakeFacesRequest $req) Based on multimodal AI large model algorithms, this API provides anti-attack detection capabilities for face images and videos. It can effectively identify highly realistic AIGC face swaps, high-definition recaptures, batch black-market attacks, watermarks, and other attack traces, enhancing the anti-counterfeiting security capabilities for images and videos.
 * @method Models\DetectReflectLivenessAndCompareResponse DetectReflectLivenessAndCompare(Models\DetectReflectLivenessAndCompareRequest $req) This API is used to detect liveness with the package generated by the liveness comparison (reflection-based) SDK, and to compare the person detected with that in the image passed in.
The image and the data generated with the SDK must be stored in COS, and the region of the COS bucket must be same as that of requests made with this API. We recommend that you pass resources with upload link APIs.
 * @method Models\GenerateReflectSequenceResponse GenerateReflectSequence(Models\GenerateReflectSequenceRequest $req) This API is used to generate an appropriate light sequence based on the information collected by the liveness comparison (reflection-based) SDK and pass the light sequence into the SDK to start the eKYC process.
The data generated with the SDK must be stored in COS, and the region of the COS bucket must be same as that of requests made with this API. We recommend that you pass resources with upload link APIs.
 * @method Models\GetAMLScreeningResultResponse GetAMLScreeningResult(Models\GetAMLScreeningResultRequest $req) Status change of continuous name list screening
 * @method Models\GetFaceIdResultIntlResponse GetFaceIdResultIntl(Models\GetFaceIdResultIntlRequest $req) This API is used to get the verification result with the corresponding SDK token after the identity verification process is completed. The SDK token is valid for 72 hours (72*3600s) after generation and can be called multiple times.
 * @method Models\GetFaceIdTokenIntlResponse GetFaceIdTokenIntl(Models\GetFaceIdTokenIntlRequest $req) This API is used to apply for an SDK token before calling the selfie verification SDK each time. The SDK token is used throughout the eKYC process and to get the verification result after the verification is completed. A token is valid for one eKYC process only.
 * @method Models\GetLivenessResultResponse GetLivenessResult(Models\GetLivenessResultRequest $req) This API is used to get the verification result with the corresponding token (SdkToken) after the liveness detection is completed. The token is valid for two hours after issuance and can be called multiple times.
 * @method Models\GetNFCResultResponse GetNFCResult(Models\GetNFCResultRequest $req) This API verifies NFC data. Pass in the NFCToken returned by the SDK, along with the document fields and portrait photo to be verified.The service automatically compares the information to verify with the decrypted document NFC data and outputs the verification result. The NFCToken generated by the SDK is valid for 10 minutes. The service is billed per query. 
The service currently supports NFC recognition and verification of the following fields and portrait photos on Chinese mainland second-generation resident identity cards, exit-entry permits for traveling to and from Hong Kong and Macao, and international passports with an NFC chip: 

-Chinese mainland second-generation resident identity card: identity card number, name, sex, ethnicity, date of birth, address, issuing authority, validity start time, validity end time, portrait photo 
-Exit-Entry Permit for Traveling to and from Hong Kong and Macao: ID number, name, sex, English name, issuing place, issuing authority, validity end time, date of birth, portrait photo, machine-readable code 
-International passports with an NFC chip: passport number, name, nationality, sex, country or region code, validity start time, validity end time, date of birth, birth place, issuing place, issuing authority, portrait photo, machine-readable code
 * @method Models\GetNFCTokenResponse GetNFCToken(Models\GetNFCTokenRequest $req) NFC verification service: obtain Token information (valid for 10 minutes) for the NFC identify request. This API supports NFC recognition and verification of the following documents:

-Chinese mainland second-generation resident identity card
-Exit-Entry Permit for Traveling to and from Hong Kong and Macao
-International passports with an NFC chip
 * @method Models\GetSdkVerificationResultResponse GetSdkVerificationResult(Models\GetSdkVerificationResultRequest $req) This API is used to get the verification result with the corresponding token after the SDK-based verification is completed. The token is valid for three days after issuance and can be called multiple times.
 * @method Models\GetWebVerificationResultIntlResponse GetWebVerificationResultIntl(Models\GetWebVerificationResultIntlRequest $req) After completing the Web verification process, call this API with the verification token (BizToken) to query the verification result info. The BizToken is valid within three days (259,200 seconds) after application and can be called multiple times.
 * @method Models\IdCardOCRVerificationResponse IdCardOCRVerification(Models\IdCardOCRVerificationRequest $req) This API is used to validate the authenticity and consistency of the name and identity card number. You can provide the required verification information by manually inputting the name and identity card number or importing the ID card portrait side image.
 * @method Models\IdCardVerificationResponse IdCardVerification(Models\IdCardVerificationRequest $req) This API is used to validate the authenticity and consistency of the name and identity card number.
 * @method Models\ImageRecognitionV2Response ImageRecognitionV2(Models\ImageRecognitionV2Request $req) This API is used to judge whether the image passed in and the ID photo in the authoritative database belong to the same person based on the identity information.
 * @method Models\ListEKYCWebhooksResponse ListEKYCWebhooks(Models\ListEKYCWebhooksRequest $req) This API queries the list of Webhook configurations.
 * @method Models\LivenessCompareResponse LivenessCompare(Models\LivenessCompareRequest $req) This API is used to pass in a video and a photo, determine whether the person in the video is real, and if yes, then determine whether the person in the video is the same as that in the photo.
This API on the legacy version will continue to serve existing users but will be unavailable to new users. We recommend you use `VideoLivenessCompare` for better service quality.
 * @method Models\MobileNetworkTimeVerificationResponse MobileNetworkTimeVerification(Models\MobileNetworkTimeVerificationRequest $req) This API is used to query the duration of a mobile number. Enter mobile number to query.
 * @method Models\MobileStatusResponse MobileStatus(Models\MobileStatusRequest $req) This API is used to verify phone number status. You can enter mobile number to query.
 * @method Models\PhoneVerificationResponse PhoneVerification(Models\PhoneVerificationRequest $req) This API is used to validate the authenticity and consistency of the mobile number, name, and identity card number. For details on supported mobile number segments, see the <a href="https://www.tencentcloud.com/document/product/1061/79689">carrier</a> document.
 * @method Models\RunAMLNameScreeningResponse RunAMLNameScreening(Models\RunAMLNameScreeningRequest $req) AML list screening
 * @method Models\UpdateAMLCustomerProfileResponse UpdateAMLCustomerProfile(Models\UpdateAMLCustomerProfileRequest $req) AML list screening
 * @method Models\UpdateAMLOngoingScreeningStatusResponse UpdateAMLOngoingScreeningStatus(Models\UpdateAMLOngoingScreeningStatusRequest $req) Continuous name list screening status change
 * @method Models\UpdateEKYCWebhookResponse UpdateEKYCWebhook(Models\UpdateEKYCWebhookRequest $req) This API is used to update Webhook configurations.
 * @method Models\VideoLivenessCompareResponse VideoLivenessCompare(Models\VideoLivenessCompareRequest $req) This API is used to pass in URLs of a video and a photo, determine whether the person in the video is real, and if yes, then determine whether the person in the video is the same as that in the photo.
 */

class FaceidClient extends AbstractClient
{
    /**
     * @var string
     */
    protected $endpoint = "faceid.intl.tencentcloudapi.com";

    /**
     * @var string
     */
    protected $service = "faceid";

    /**
     * @var string
     */
    protected $version = "2018-03-01";

    /**
     * @param Credential $credential
     * @param string $region
     * @param ClientProfile|null $profile
     * @throws TencentCloudSDKException
     */
    function __construct($credential, $region, $profile=null)
    {
        parent::__construct($this->endpoint, $this->version, $credential, $region, $profile);
    }

    public function returnResponse($action, $response)
    {
        $respClass = "TencentCloud"."\\".ucfirst("faceid")."\\"."V20180301\\Models"."\\".ucfirst($action)."Response";
        $obj = new $respClass();
        $obj->deserialize($response);
        return $obj;
    }
}
