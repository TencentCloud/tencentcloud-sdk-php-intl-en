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
namespace TencentCloud\Vod\V20240718\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateStorageCredentials request structure.
 *
 * @method integer getSubAppId() Obtain <p><b>VOD pro edition <a href="/document/product/266/14574?from_cn_redirect=1">application</a> ID.</b></p>
 * @method void setSubAppId(integer $SubAppId) Set <p><b>VOD pro edition <a href="/document/product/266/14574?from_cn_redirect=1">application</a> ID.</b></p>
 * @method string getPolicy() Obtain <p>After assembling the policy according to the syntax below, serialize it into a string, then URL Encode it, and use the result as the Policy field input parameter. The server will URL Decode this field and grant temporary access credential permissions according to the parsed policy. Please pass in the parameters according to standards.<br>Note:<br>1. For policy syntax, refer to <a href="/document/product/598/10603">Access Management Policy</a>.<br>2. The policy cannot contain the principal element.<br>3. The action element of the policy only supports: <li>name/vod:PutObject;</li><li>name/vod:ListParts;</li><li>name/vod:PostObject;</li><li>name/vod:InitiateMultipartUpload;</li><li>name/vod:UploadPart;</li><li>name/vod:CompleteMultipartUpload;</li><li>name/vod:AbortMultipartUpload;</li><li>name/vod:ListMultipartUploads;</li>4. The resource element of the policy is filled in the format: <code>qcs::vod:[storage region]:uid/[account AppID]:prefix//[VOD application ID]/[bucket ID]/[storage path]</code>, where the storage region, account AppID, VOD application ID, bucket ID, and storage path should be filled in as needed. Other content cannot be modified. For example: <code>qcs:ap-chongqing:vod::uid/1231456789:prefix//1234567890/2ceds3ew323w3mu/file_path</code>.</p>
 * @method void setPolicy(string $Policy) Set <p>After assembling the policy according to the syntax below, serialize it into a string, then URL Encode it, and use the result as the Policy field input parameter. The server will URL Decode this field and grant temporary access credential permissions according to the parsed policy. Please pass in the parameters according to standards.<br>Note:<br>1. For policy syntax, refer to <a href="/document/product/598/10603">Access Management Policy</a>.<br>2. The policy cannot contain the principal element.<br>3. The action element of the policy only supports: <li>name/vod:PutObject;</li><li>name/vod:ListParts;</li><li>name/vod:PostObject;</li><li>name/vod:InitiateMultipartUpload;</li><li>name/vod:UploadPart;</li><li>name/vod:CompleteMultipartUpload;</li><li>name/vod:AbortMultipartUpload;</li><li>name/vod:ListMultipartUploads;</li>4. The resource element of the policy is filled in the format: <code>qcs::vod:[storage region]:uid/[account AppID]:prefix//[VOD application ID]/[bucket ID]/[storage path]</code>, where the storage region, account AppID, VOD application ID, bucket ID, and storage path should be filled in as needed. Other content cannot be modified. For example: <code>qcs:ap-chongqing:vod::uid/1231456789:prefix//1234567890/2ceds3ew323w3mu/file_path</code>.</p>
 * @method integer getDurationSeconds() Obtain <p>Specify the validity period of the temporary certificate. Unit: seconds.<br>Default: 1800 seconds. Maximum: 129600 seconds.</p>
 * @method void setDurationSeconds(integer $DurationSeconds) Set <p>Specify the validity period of the temporary certificate. Unit: seconds.<br>Default: 1800 seconds. Maximum: 129600 seconds.</p>
 */
class CreateStorageCredentialsRequest extends AbstractModel
{
    /**
     * @var integer <p><b>VOD pro edition <a href="/document/product/266/14574?from_cn_redirect=1">application</a> ID.</b></p>
     */
    public $SubAppId;

    /**
     * @var string <p>After assembling the policy according to the syntax below, serialize it into a string, then URL Encode it, and use the result as the Policy field input parameter. The server will URL Decode this field and grant temporary access credential permissions according to the parsed policy. Please pass in the parameters according to standards.<br>Note:<br>1. For policy syntax, refer to <a href="/document/product/598/10603">Access Management Policy</a>.<br>2. The policy cannot contain the principal element.<br>3. The action element of the policy only supports: <li>name/vod:PutObject;</li><li>name/vod:ListParts;</li><li>name/vod:PostObject;</li><li>name/vod:InitiateMultipartUpload;</li><li>name/vod:UploadPart;</li><li>name/vod:CompleteMultipartUpload;</li><li>name/vod:AbortMultipartUpload;</li><li>name/vod:ListMultipartUploads;</li>4. The resource element of the policy is filled in the format: <code>qcs::vod:[storage region]:uid/[account AppID]:prefix//[VOD application ID]/[bucket ID]/[storage path]</code>, where the storage region, account AppID, VOD application ID, bucket ID, and storage path should be filled in as needed. Other content cannot be modified. For example: <code>qcs:ap-chongqing:vod::uid/1231456789:prefix//1234567890/2ceds3ew323w3mu/file_path</code>.</p>
     */
    public $Policy;

    /**
     * @var integer <p>Specify the validity period of the temporary certificate. Unit: seconds.<br>Default: 1800 seconds. Maximum: 129600 seconds.</p>
     */
    public $DurationSeconds;

    /**
     * @param integer $SubAppId <p><b>VOD pro edition <a href="/document/product/266/14574?from_cn_redirect=1">application</a> ID.</b></p>
     * @param string $Policy <p>After assembling the policy according to the syntax below, serialize it into a string, then URL Encode it, and use the result as the Policy field input parameter. The server will URL Decode this field and grant temporary access credential permissions according to the parsed policy. Please pass in the parameters according to standards.<br>Note:<br>1. For policy syntax, refer to <a href="/document/product/598/10603">Access Management Policy</a>.<br>2. The policy cannot contain the principal element.<br>3. The action element of the policy only supports: <li>name/vod:PutObject;</li><li>name/vod:ListParts;</li><li>name/vod:PostObject;</li><li>name/vod:InitiateMultipartUpload;</li><li>name/vod:UploadPart;</li><li>name/vod:CompleteMultipartUpload;</li><li>name/vod:AbortMultipartUpload;</li><li>name/vod:ListMultipartUploads;</li>4. The resource element of the policy is filled in the format: <code>qcs::vod:[storage region]:uid/[account AppID]:prefix//[VOD application ID]/[bucket ID]/[storage path]</code>, where the storage region, account AppID, VOD application ID, bucket ID, and storage path should be filled in as needed. Other content cannot be modified. For example: <code>qcs:ap-chongqing:vod::uid/1231456789:prefix//1234567890/2ceds3ew323w3mu/file_path</code>.</p>
     * @param integer $DurationSeconds <p>Specify the validity period of the temporary certificate. Unit: seconds.<br>Default: 1800 seconds. Maximum: 129600 seconds.</p>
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
        if (array_key_exists("SubAppId",$param) and $param["SubAppId"] !== null) {
            $this->SubAppId = $param["SubAppId"];
        }

        if (array_key_exists("Policy",$param) and $param["Policy"] !== null) {
            $this->Policy = $param["Policy"];
        }

        if (array_key_exists("DurationSeconds",$param) and $param["DurationSeconds"] !== null) {
            $this->DurationSeconds = $param["DurationSeconds"];
        }
    }
}
