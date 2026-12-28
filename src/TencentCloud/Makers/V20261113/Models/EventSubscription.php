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
 * Event subscription details.
 *
 * @method string getSubscriptionId() Obtain <p>Subscription ID.</p>
 * @method void setSubscriptionId(string $SubscriptionId) Set <p>Subscription ID.</p>
 * @method string getZoneId() Obtain <p>Site ID.</p>
 * @method void setZoneId(string $ZoneId) Set <p>Site ID.</p>
 * @method array getProjectIds() Obtain <p>List of project IDs subscribed. A null value indicates all projects under the site are subscribed.</p>
 * @method void setProjectIds(array $ProjectIds) Set <p>List of project IDs subscribed. A null value indicates all projects under the site are subscribed.</p>
 * @method array getEventTypes() Obtain <p>List of subscribed event types.</p>
 * @method void setEventTypes(array $EventTypes) Set <p>List of subscribed event types.</p>
 * @method string getNotificationType() Obtain <p>Notification method: webhook (Webhook push) or internal (in-site message).</p>
 * @method void setNotificationType(string $NotificationType) Set <p>Notification method: webhook (Webhook push) or internal (in-site message).</p>
 * @method string getTargetUrl() Obtain <p>Webhook push URL. It is null for non-webhook methods.</p>
 * @method void setTargetUrl(string $TargetUrl) Set <p>Webhook push URL. It is null for non-webhook methods.</p>
 * @method boolean getIsActive() Obtain <p>Whether to enable.</p>
 * @method void setIsActive(boolean $IsActive) Set <p>Whether to enable.</p>
 * @method string getCreatedAt() Obtain <p>Creation time in ISO 8601 format (UTC).</p>
 * @method void setCreatedAt(string $CreatedAt) Set <p>Creation time in ISO 8601 format (UTC).</p>
 * @method string getUpdatedAt() Obtain <p>Update time in ISO 8601 format (UTC).</p>
 * @method void setUpdatedAt(string $UpdatedAt) Set <p>Update time in ISO 8601 format (UTC).</p>
 */
class EventSubscription extends AbstractModel
{
    /**
     * @var string <p>Subscription ID.</p>
     */
    public $SubscriptionId;

    /**
     * @var string <p>Site ID.</p>
     */
    public $ZoneId;

    /**
     * @var array <p>List of project IDs subscribed. A null value indicates all projects under the site are subscribed.</p>
     */
    public $ProjectIds;

    /**
     * @var array <p>List of subscribed event types.</p>
     */
    public $EventTypes;

    /**
     * @var string <p>Notification method: webhook (Webhook push) or internal (in-site message).</p>
     */
    public $NotificationType;

    /**
     * @var string <p>Webhook push URL. It is null for non-webhook methods.</p>
     */
    public $TargetUrl;

    /**
     * @var boolean <p>Whether to enable.</p>
     */
    public $IsActive;

    /**
     * @var string <p>Creation time in ISO 8601 format (UTC).</p>
     */
    public $CreatedAt;

    /**
     * @var string <p>Update time in ISO 8601 format (UTC).</p>
     */
    public $UpdatedAt;

    /**
     * @param string $SubscriptionId <p>Subscription ID.</p>
     * @param string $ZoneId <p>Site ID.</p>
     * @param array $ProjectIds <p>List of project IDs subscribed. A null value indicates all projects under the site are subscribed.</p>
     * @param array $EventTypes <p>List of subscribed event types.</p>
     * @param string $NotificationType <p>Notification method: webhook (Webhook push) or internal (in-site message).</p>
     * @param string $TargetUrl <p>Webhook push URL. It is null for non-webhook methods.</p>
     * @param boolean $IsActive <p>Whether to enable.</p>
     * @param string $CreatedAt <p>Creation time in ISO 8601 format (UTC).</p>
     * @param string $UpdatedAt <p>Update time in ISO 8601 format (UTC).</p>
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
        if (array_key_exists("SubscriptionId",$param) and $param["SubscriptionId"] !== null) {
            $this->SubscriptionId = $param["SubscriptionId"];
        }

        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("ProjectIds",$param) and $param["ProjectIds"] !== null) {
            $this->ProjectIds = $param["ProjectIds"];
        }

        if (array_key_exists("EventTypes",$param) and $param["EventTypes"] !== null) {
            $this->EventTypes = $param["EventTypes"];
        }

        if (array_key_exists("NotificationType",$param) and $param["NotificationType"] !== null) {
            $this->NotificationType = $param["NotificationType"];
        }

        if (array_key_exists("TargetUrl",$param) and $param["TargetUrl"] !== null) {
            $this->TargetUrl = $param["TargetUrl"];
        }

        if (array_key_exists("IsActive",$param) and $param["IsActive"] !== null) {
            $this->IsActive = $param["IsActive"];
        }

        if (array_key_exists("CreatedAt",$param) and $param["CreatedAt"] !== null) {
            $this->CreatedAt = $param["CreatedAt"];
        }

        if (array_key_exists("UpdatedAt",$param) and $param["UpdatedAt"] !== null) {
            $this->UpdatedAt = $param["UpdatedAt"];
        }
    }
}
