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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Policy information for creating a masking policy
 *
 * @method string getStrategyName() Obtain Policy name. Required. It must be 1 to 128 characters in length and unique within the same project.
 * @method void setStrategyName(string $StrategyName) Set Policy name. Required. It must be 1 to 128 characters in length and unique within the same project.
 * @method array getGroups() Obtain List of masking rules for user groups. Required. It must contain at least one rule. Each rule describes the masking method for a user group.
 * @method void setGroups(array $Groups) Set List of masking rules for user groups. Required. It must contain at least one rule. Each rule describes the masking method for a user group.
 * @method string getStrategyType() Obtain Policy type. Required. It is directly passed through to DLC. Valid values: MASK_SHOW_FIRST_4 (retain the first four characters), MASK_SHOW_LAST_4 (retain the last four characters), MASK_HASH (hash masking), MASK_DATE_SHOW_YEAR (date masking retaining the year), MASK_NULL (set to NULL), and MASK_DEFAULT (default masking).
 * @method void setStrategyType(string $StrategyType) Set Policy type. Required. It is directly passed through to DLC. Valid values: MASK_SHOW_FIRST_4 (retain the first four characters), MASK_SHOW_LAST_4 (retain the last four characters), MASK_HASH (hash masking), MASK_DATE_SHOW_YEAR (date masking retaining the year), MASK_NULL (set to NULL), and MASK_DEFAULT (default masking).
 * @method string getStrategyDesc() Obtain Policy description. Optional. It can contain up to 512 characters.
 * @method void setStrategyDesc(string $StrategyDesc) Set Policy description. Optional. It can contain up to 512 characters.
 * @method string getStrategyId() Obtain Policy ID
 * @method void setStrategyId(string $StrategyId) Set Policy ID
 * @method array getLabels() Obtain List of sensitive labels currently bound to the masking policy. Use case: In the table details pop-up, it displays "which sensitive labels are associated with this policy", and the frontend can show it on hover. Data source: meta_label_mask_policy_rel JOIN meta_biz_label in the catalog-manager domain, queried by policy_id. It is an empty array when no sensitive label is associated. Precondition: It is meaningful to query only when the parent ColumnInfo.DataMaskStrategyInfo is not empty.
 * @method void setLabels(array $Labels) Set List of sensitive labels currently bound to the masking policy. Use case: In the table details pop-up, it displays "which sensitive labels are associated with this policy", and the frontend can show it on hover. Data source: meta_label_mask_policy_rel JOIN meta_biz_label in the catalog-manager domain, queried by policy_id. It is an empty array when no sensitive label is associated. Precondition: It is meaningful to query only when the parent ColumnInfo.DataMaskStrategyInfo is not empty.
 */
class DataMaskStrategyInfo extends AbstractModel
{
    /**
     * @var string Policy name. Required. It must be 1 to 128 characters in length and unique within the same project.
     */
    public $StrategyName;

    /**
     * @var array List of masking rules for user groups. Required. It must contain at least one rule. Each rule describes the masking method for a user group.
     */
    public $Groups;

    /**
     * @var string Policy type. Required. It is directly passed through to DLC. Valid values: MASK_SHOW_FIRST_4 (retain the first four characters), MASK_SHOW_LAST_4 (retain the last four characters), MASK_HASH (hash masking), MASK_DATE_SHOW_YEAR (date masking retaining the year), MASK_NULL (set to NULL), and MASK_DEFAULT (default masking).
     */
    public $StrategyType;

    /**
     * @var string Policy description. Optional. It can contain up to 512 characters.
     */
    public $StrategyDesc;

    /**
     * @var string Policy ID
     */
    public $StrategyId;

    /**
     * @var array List of sensitive labels currently bound to the masking policy. Use case: In the table details pop-up, it displays "which sensitive labels are associated with this policy", and the frontend can show it on hover. Data source: meta_label_mask_policy_rel JOIN meta_biz_label in the catalog-manager domain, queried by policy_id. It is an empty array when no sensitive label is associated. Precondition: It is meaningful to query only when the parent ColumnInfo.DataMaskStrategyInfo is not empty.
     */
    public $Labels;

    /**
     * @param string $StrategyName Policy name. Required. It must be 1 to 128 characters in length and unique within the same project.
     * @param array $Groups List of masking rules for user groups. Required. It must contain at least one rule. Each rule describes the masking method for a user group.
     * @param string $StrategyType Policy type. Required. It is directly passed through to DLC. Valid values: MASK_SHOW_FIRST_4 (retain the first four characters), MASK_SHOW_LAST_4 (retain the last four characters), MASK_HASH (hash masking), MASK_DATE_SHOW_YEAR (date masking retaining the year), MASK_NULL (set to NULL), and MASK_DEFAULT (default masking).
     * @param string $StrategyDesc Policy description. Optional. It can contain up to 512 characters.
     * @param string $StrategyId Policy ID
     * @param array $Labels List of sensitive labels currently bound to the masking policy. Use case: In the table details pop-up, it displays "which sensitive labels are associated with this policy", and the frontend can show it on hover. Data source: meta_label_mask_policy_rel JOIN meta_biz_label in the catalog-manager domain, queried by policy_id. It is an empty array when no sensitive label is associated. Precondition: It is meaningful to query only when the parent ColumnInfo.DataMaskStrategyInfo is not empty.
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
        if (array_key_exists("StrategyName",$param) and $param["StrategyName"] !== null) {
            $this->StrategyName = $param["StrategyName"];
        }

        if (array_key_exists("Groups",$param) and $param["Groups"] !== null) {
            $this->Groups = [];
            foreach ($param["Groups"] as $key => $value){
                $obj = new DataMaskGroup();
                $obj->deserialize($value);
                array_push($this->Groups, $obj);
            }
        }

        if (array_key_exists("StrategyType",$param) and $param["StrategyType"] !== null) {
            $this->StrategyType = $param["StrategyType"];
        }

        if (array_key_exists("StrategyDesc",$param) and $param["StrategyDesc"] !== null) {
            $this->StrategyDesc = $param["StrategyDesc"];
        }

        if (array_key_exists("StrategyId",$param) and $param["StrategyId"] !== null) {
            $this->StrategyId = $param["StrategyId"];
        }

        if (array_key_exists("Labels",$param) and $param["Labels"] !== null) {
            $this->Labels = [];
            foreach ($param["Labels"] as $key => $value){
                $obj = new DataMaskLabelInfo();
                $obj->deserialize($value);
                array_push($this->Labels, $obj);
            }
        }
    }
}
