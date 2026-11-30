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

namespace TencentCloud\Ssm\V20190923;

use TencentCloud\Common\AbstractClient;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Credential;
use TencentCloud\Ssm\V20190923\Models as Models;

/**
 * @method Models\CreateProductSecretResponse CreateProductSecret(Models\CreateProductSecretRequest $req) This API is used to create a cloud product secret.
 * @method Models\CreateSSHKeyPairSecretResponse CreateSSHKeyPairSecret(Models\CreateSSHKeyPairSecretRequest $req) This API is used to create a secret for hosting an SSH key pair.
 * @method Models\CreateSecretResponse CreateSecret(Models\CreateSecretRequest $req) This API is used to create a new secret encrypted and protected by KMS. You can create up to 1,000 secrets in each Region.
 * @method Models\CreateServiceResponse CreateService(Models\CreateServiceRequest $req) This API is used to activate the ssm service.
 * @method Models\DeleteSecretResponse DeleteSecret(Models\DeleteSecretRequest $req) This API is used to delete the specified secret. You can use the RecoveryWindowInDays parameter to specify immediate deletion or scheduled deletion. For a secret scheduled for deletion, its status will be PendingDelete before the deletion date arrives, and it can be restored by calling RestoreSecret. After the specified deletion date, it will be permanently deleted. You must first disable the secret by calling DisableSecret before you can delete it (or schedule its deletion).
 * @method Models\DeleteSecretVersionResponse DeleteSecretVersion(Models\DeleteSecretVersionRequest $req) This API is used to delete a specified custom secret version. The deletion takes effect immediately. A version bound to the Stage_Current label cannot be deleted. Migrate the label to another version through UpdateSecret first.
 * @method Models\DescribeAsyncRequestInfoResponse DescribeAsyncRequestInfo(Models\DescribeAsyncRequestInfoRequest $req) This API is used to query the execution result of an async task.
 * @method Models\DescribeRotationDetailResponse DescribeRotationDetail(Models\DescribeRotationDetailRequest $req) This API is used to query the details of a secret rotation policy.
This API is only applicable to cloud product secrets.
 * @method Models\DescribeRotationHistoryResponse DescribeRotationHistory(Models\DescribeRotationHistoryRequest $req) This API is used to query the rotation history versions of a secret.
This API is only applicable to cloud product secrets.
 * @method Models\DescribeSecretResponse DescribeSecret(Models\DescribeSecretRequest $req) This API is used to obtain the detailed attribute information of a credential.
 * @method Models\DescribeSupportedProductsResponse DescribeSupportedProducts(Models\DescribeSupportedProductsRequest $req) This API is used to query the list of supported cloud products.
 * @method Models\DisableSecretResponse DisableSecret(Models\DisableSecretRequest $req) This API is used to disable a specified secret. After being disabled, the secret status is Disabled, and its plaintext cannot be obtained through the API.
 * @method Models\EnableSecretResponse EnableSecret(Models\EnableSecretRequest $req) This API is used to enable a secret and set its status to Enabled. You can obtain the plaintext of the secret by calling the GetSecretValue API. A secret in the PendingDelete state cannot be enabled directly. You need to restore it by calling the RestoreSecret API before enabling it.
 * @method Models\GetRegionsResponse GetRegions(Models\GetRegionsRequest $req) Obtaining the List of Regions Displayed in the Console
 * @method Models\GetSSHKeyPairValueResponse GetSSHKeyPairValue(Models\GetSSHKeyPairValueRequest $req) This API is used to obtain the plaintext information of an SSH key pair credential.
 * @method Models\GetSecretValueResponse GetSecretValue(Models\GetSecretValueRequest $req) For a user-defined secret, this API is used to obtain the plaintext information of the secret by specifying the secret name and version.
For a cloud product secret such as a Mysql secret, this API is used to obtain the plaintext information of a historical rotated secret by specifying the secret name and historical version number. To obtain the plaintext of the secret version currently in use, set the version number to SSM_Current.
 * @method Models\GetServiceStatusResponse GetServiceStatus(Models\GetServiceStatusRequest $req) This API is used to obtain the user's SecretsManager service activation status.
 * @method Models\ListSecretVersionIdsResponse ListSecretVersionIds(Models\ListSecretVersionIdsRequest $req) This API is used to obtain the version list information of a specified secret.
 * @method Models\ListSecretsResponse ListSecrets(Models\ListSecretsRequest $req) This API is used to obtain a detailed list of all credentials. You can specify filter fields, sorting methods, and so on.
 * @method Models\PutSecretValueResponse PutSecretValue(Models\PutSecretValueRequest $req) This API is used to create a version under a specified secret. Custom secrets are supported. If VersionId is not specified, the system generates a version number and returns it in the response. You can specify Stage_Current to bind a stage label to the new version.
A secret can contain up to 10 versions. You must specify either SecretBinary or SecretString, but not both.
 * @method Models\RestoreSecretResponse RestoreSecret(Models\RestoreSecretRequest $req) This API is used to restore a secret that is pending deletion (in the PendingDelete state) and cancel its scheduled deletion. A secret whose scheduled deletion is canceled will be in the Disabled state. To resume using it, enable the secret by calling the EnableSecret API.
 * @method Models\RotateProductSecretResponse RotateProductSecret(Models\RotateProductSecretRequest $req) This API is used to rotate a cloud product secret or a cloud API key pair secret.
This API is only applicable to cloud product secrets in the Enabled state or cloud API key pair secrets in the Enable state. It is not applicable to cloud product secrets or cloud API key pair secrets in other states, or to user-defined secrets.
 * @method Models\UpdateDescriptionResponse UpdateDescription(Models\UpdateDescriptionRequest $req) This API is used to modify the description of a specified secret. Only secrets in the Enabled or Disabled state can be modified.
 * @method Models\UpdateRotationStatusResponse UpdateRotationStatus(Models\UpdateRotationStatusRequest $req) This API is used to set the rotation policy for a cloud product secret. You can set:
Whether to enable rotation
Rotation period
Rotation start time
 * @method Models\UpdateSecretResponse UpdateSecret(Models\UpdateSecretRequest $req) This API is used to update the content of a specified secret version, or to set or migrate the Stage_Current label of an existing version.
This API is used to update secret content. It supports custom secrets, and the new content is encrypted and overwrites the original content. Setting version labels supports custom secrets, cloud product secrets, and Redis/MongoDB secrets. Cloud product secrets and Redis/MongoDB secrets only support setting or migrating labels.
 */

class SsmClient extends AbstractClient
{
    /**
     * @var string
     */
    protected $endpoint = "ssm.intl.tencentcloudapi.com";

    /**
     * @var string
     */
    protected $service = "ssm";

    /**
     * @var string
     */
    protected $version = "2019-09-23";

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
        $respClass = "TencentCloud"."\\".ucfirst("ssm")."\\"."V20190923\\Models"."\\".ucfirst($action)."Response";
        $obj = new $respClass();
        $obj->deserialize($response);
        return $obj;
    }
}
