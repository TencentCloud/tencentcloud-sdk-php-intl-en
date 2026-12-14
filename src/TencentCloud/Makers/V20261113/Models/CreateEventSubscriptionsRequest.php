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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateEventSubscriptions request structure.
 *
 * @method string getZoneId() Obtain <p>Makers site ID</p>
 * @method void setZoneId(string $ZoneId) Set <p>Makers site ID</p>
 * @method array getEventTypes() Obtain <p>List of subscribed event types. At least 1 event type is required. Valid values: deployment.created (deployment created), deployment.building (deployment building), deployment.succeeded (deployment succeeded), deployment.failed (deployment failed), deployment.promoted (deployment promoted), project.created (project created), project.deleted (project deleted), project.updated (project updated), domain.added (domain added), domain.verified (domain verified), domain.ssl.issued (domain SSL certificate issued)</p>
 * @method void setEventTypes(array $EventTypes) Set <p>List of subscribed event types. At least 1 event type is required. Valid values: deployment.created (deployment created), deployment.building (deployment building), deployment.succeeded (deployment succeeded), deployment.failed (deployment failed), deployment.promoted (deployment promoted), project.created (project created), project.deleted (project deleted), project.updated (project updated), domain.added (domain added), domain.verified (domain verified), domain.ssl.issued (domain SSL certificate issued)</p>
 * @method string getNotificationType() Obtain <p>Notification method. Valid values: webhook (Webhook push) and internal (in-app message)</p>
 * @method void setNotificationType(string $NotificationType) Set <p>Notification method. Valid values: webhook (Webhook push) and internal (in-app message)</p>
 * @method array getProjectIds() Obtain <p>List of subscribed project IDs. Each ID is 6 to 64 characters in length. If not specified, all projects under the site are subscribed (including projects created later)</p>
 * @method void setProjectIds(array $ProjectIds) Set <p>List of subscribed project IDs. Each ID is 6 to 64 characters in length. If not specified, all projects under the site are subscribed (including projects created later)</p>
 * @method string getTargetUrl() Obtain <p>Webhook push URL. It must start with http:// or https:// and can contain up to 500 characters. This parameter is required when NotificationType is webhook</p>
 * @method void setTargetUrl(string $TargetUrl) Set <p>Webhook push URL. It must start with http:// or https:// and can contain up to 500 characters. This parameter is required when NotificationType is webhook</p>
 * @method string getWebhookToken() Obtain <p>Webhook authentication Token, 8 to 128 characters in length. It is carried during push for the receiver to verify the source. If not specified, it is automatically generated and returned in the output parameters</p>
 * @method void setWebhookToken(string $WebhookToken) Set <p>Webhook authentication Token, 8 to 128 characters in length. It is carried during push for the receiver to verify the source. If not specified, it is automatically generated and returned in the output parameters</p>
 * @method boolean getIsActive() Obtain <p>Whether to enable the subscription. Default value: true</p>
 * @method void setIsActive(boolean $IsActive) Set <p>Whether to enable the subscription. Default value: true</p>
 */
class CreateEventSubscriptionsRequest extends AbstractModel
{
    /**
     * @var string <p>Makers site ID</p>
     */
    public $ZoneId;

    /**
     * @var array <p>List of subscribed event types. At least 1 event type is required. Valid values: deployment.created (deployment created), deployment.building (deployment building), deployment.succeeded (deployment succeeded), deployment.failed (deployment failed), deployment.promoted (deployment promoted), project.created (project created), project.deleted (project deleted), project.updated (project updated), domain.added (domain added), domain.verified (domain verified), domain.ssl.issued (domain SSL certificate issued)</p>
     */
    public $EventTypes;

    /**
     * @var string <p>Notification method. Valid values: webhook (Webhook push) and internal (in-app message)</p>
     */
    public $NotificationType;

    /**
     * @var array <p>List of subscribed project IDs. Each ID is 6 to 64 characters in length. If not specified, all projects under the site are subscribed (including projects created later)</p>
     */
    public $ProjectIds;

    /**
     * @var string <p>Webhook push URL. It must start with http:// or https:// and can contain up to 500 characters. This parameter is required when NotificationType is webhook</p>
     */
    public $TargetUrl;

    /**
     * @var string <p>Webhook authentication Token, 8 to 128 characters in length. It is carried during push for the receiver to verify the source. If not specified, it is automatically generated and returned in the output parameters</p>
     */
    public $WebhookToken;

    /**
     * @var boolean <p>Whether to enable the subscription. Default value: true</p>
     */
    public $IsActive;

    /**
     * @param string $ZoneId <p>Makers site ID</p>
     * @param array $EventTypes <p>List of subscribed event types. At least 1 event type is required. Valid values: deployment.created (deployment created), deployment.building (deployment building), deployment.succeeded (deployment succeeded), deployment.failed (deployment failed), deployment.promoted (deployment promoted), project.created (project created), project.deleted (project deleted), project.updated (project updated), domain.added (domain added), domain.verified (domain verified), domain.ssl.issued (domain SSL certificate issued)</p>
     * @param string $NotificationType <p>Notification method. Valid values: webhook (Webhook push) and internal (in-app message)</p>
     * @param array $ProjectIds <p>List of subscribed project IDs. Each ID is 6 to 64 characters in length. If not specified, all projects under the site are subscribed (including projects created later)</p>
     * @param string $TargetUrl <p>Webhook push URL. It must start with http:// or https:// and can contain up to 500 characters. This parameter is required when NotificationType is webhook</p>
     * @param string $WebhookToken <p>Webhook authentication Token, 8 to 128 characters in length. It is carried during push for the receiver to verify the source. If not specified, it is automatically generated and returned in the output parameters</p>
     * @param boolean $IsActive <p>Whether to enable the subscription. Default value: true</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("EventTypes",$param) and $param["EventTypes"] !== null) {
            $this->EventTypes = $param["EventTypes"];
        }

        if (array_key_exists("NotificationType",$param) and $param["NotificationType"] !== null) {
            $this->NotificationType = $param["NotificationType"];
        }

        if (array_key_exists("ProjectIds",$param) and $param["ProjectIds"] !== null) {
            $this->ProjectIds = $param["ProjectIds"];
        }

        if (array_key_exists("TargetUrl",$param) and $param["TargetUrl"] !== null) {
            $this->TargetUrl = $param["TargetUrl"];
        }

        if (array_key_exists("WebhookToken",$param) and $param["WebhookToken"] !== null) {
            $this->WebhookToken = $param["WebhookToken"];
        }

        if (array_key_exists("IsActive",$param) and $param["IsActive"] !== null) {
            $this->IsActive = $param["IsActive"];
        }
    }
}
