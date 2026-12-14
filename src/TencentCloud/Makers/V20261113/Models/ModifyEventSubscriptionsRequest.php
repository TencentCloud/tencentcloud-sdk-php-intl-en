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
 * ModifyEventSubscriptions request structure.
 *
 * @method string getZoneId() Obtain <p>Makers site ID</p>
 * @method void setZoneId(string $ZoneId) Set <p>Makers site ID</p>
 * @method string getSubscriptionId() Obtain <p>ID of the subscription to modify, that is, the SubscriptionId returned by CreateEventSubscriptions / DescribeEventSubscriptions</p>
 * @method void setSubscriptionId(string $SubscriptionId) Set <p>ID of the subscription to modify, that is, the SubscriptionId returned by CreateEventSubscriptions / DescribeEventSubscriptions</p>
 * @method array getProjectIds() Obtain <p>List of subscribed project IDs. Each ID is 6 to 64 characters in length. If specified, the entire list is replaced. If not specified, the existing list remains unchanged</p>
 * @method void setProjectIds(array $ProjectIds) Set <p>List of subscribed project IDs. Each ID is 6 to 64 characters in length. If specified, the entire list is replaced. If not specified, the existing list remains unchanged</p>
 * @method array getEventTypes() Obtain <p>List of subscribed event types. If specified, at least 1 event type is required and the entire list is replaced. If not specified, the existing list remains unchanged. Valid values: deployment.created (deployment created), deployment.building (deployment building), deployment.succeeded (deployment succeeded), deployment.failed (deployment failed), deployment.promoted (deployment promoted), project.created (project created), project.deleted (project deleted), project.updated (project updated), domain.added (domain added), domain.verified (domain verified), domain.ssl.issued (domain certificate issued)</p>
 * @method void setEventTypes(array $EventTypes) Set <p>List of subscribed event types. If specified, at least 1 event type is required and the entire list is replaced. If not specified, the existing list remains unchanged. Valid values: deployment.created (deployment created), deployment.building (deployment building), deployment.succeeded (deployment succeeded), deployment.failed (deployment failed), deployment.promoted (deployment promoted), project.created (project created), project.deleted (project deleted), project.updated (project updated), domain.added (domain added), domain.verified (domain verified), domain.ssl.issued (domain certificate issued)</p>
 * @method string getTargetUrl() Obtain <p>Webhook push URL, up to 500 characters in length. If not specified, the existing URL remains unchanged</p>
 * @method void setTargetUrl(string $TargetUrl) Set <p>Webhook push URL, up to 500 characters in length. If not specified, the existing URL remains unchanged</p>
 * @method string getWebhookToken() Obtain <p>Webhook authentication token, 8 to 128 characters in length. If not specified, the existing token remains unchanged</p>
 * @method void setWebhookToken(string $WebhookToken) Set <p>Webhook authentication token, 8 to 128 characters in length. If not specified, the existing token remains unchanged</p>
 * @method boolean getIsActive() Obtain <p>Whether to enable the subscription. If not specified, the existing setting remains unchanged</p>
 * @method void setIsActive(boolean $IsActive) Set <p>Whether to enable the subscription. If not specified, the existing setting remains unchanged</p>
 */
class ModifyEventSubscriptionsRequest extends AbstractModel
{
    /**
     * @var string <p>Makers site ID</p>
     */
    public $ZoneId;

    /**
     * @var string <p>ID of the subscription to modify, that is, the SubscriptionId returned by CreateEventSubscriptions / DescribeEventSubscriptions</p>
     */
    public $SubscriptionId;

    /**
     * @var array <p>List of subscribed project IDs. Each ID is 6 to 64 characters in length. If specified, the entire list is replaced. If not specified, the existing list remains unchanged</p>
     */
    public $ProjectIds;

    /**
     * @var array <p>List of subscribed event types. If specified, at least 1 event type is required and the entire list is replaced. If not specified, the existing list remains unchanged. Valid values: deployment.created (deployment created), deployment.building (deployment building), deployment.succeeded (deployment succeeded), deployment.failed (deployment failed), deployment.promoted (deployment promoted), project.created (project created), project.deleted (project deleted), project.updated (project updated), domain.added (domain added), domain.verified (domain verified), domain.ssl.issued (domain certificate issued)</p>
     */
    public $EventTypes;

    /**
     * @var string <p>Webhook push URL, up to 500 characters in length. If not specified, the existing URL remains unchanged</p>
     */
    public $TargetUrl;

    /**
     * @var string <p>Webhook authentication token, 8 to 128 characters in length. If not specified, the existing token remains unchanged</p>
     */
    public $WebhookToken;

    /**
     * @var boolean <p>Whether to enable the subscription. If not specified, the existing setting remains unchanged</p>
     */
    public $IsActive;

    /**
     * @param string $ZoneId <p>Makers site ID</p>
     * @param string $SubscriptionId <p>ID of the subscription to modify, that is, the SubscriptionId returned by CreateEventSubscriptions / DescribeEventSubscriptions</p>
     * @param array $ProjectIds <p>List of subscribed project IDs. Each ID is 6 to 64 characters in length. If specified, the entire list is replaced. If not specified, the existing list remains unchanged</p>
     * @param array $EventTypes <p>List of subscribed event types. If specified, at least 1 event type is required and the entire list is replaced. If not specified, the existing list remains unchanged. Valid values: deployment.created (deployment created), deployment.building (deployment building), deployment.succeeded (deployment succeeded), deployment.failed (deployment failed), deployment.promoted (deployment promoted), project.created (project created), project.deleted (project deleted), project.updated (project updated), domain.added (domain added), domain.verified (domain verified), domain.ssl.issued (domain certificate issued)</p>
     * @param string $TargetUrl <p>Webhook push URL, up to 500 characters in length. If not specified, the existing URL remains unchanged</p>
     * @param string $WebhookToken <p>Webhook authentication token, 8 to 128 characters in length. If not specified, the existing token remains unchanged</p>
     * @param boolean $IsActive <p>Whether to enable the subscription. If not specified, the existing setting remains unchanged</p>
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

        if (array_key_exists("SubscriptionId",$param) and $param["SubscriptionId"] !== null) {
            $this->SubscriptionId = $param["SubscriptionId"];
        }

        if (array_key_exists("ProjectIds",$param) and $param["ProjectIds"] !== null) {
            $this->ProjectIds = $param["ProjectIds"];
        }

        if (array_key_exists("EventTypes",$param) and $param["EventTypes"] !== null) {
            $this->EventTypes = $param["EventTypes"];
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
