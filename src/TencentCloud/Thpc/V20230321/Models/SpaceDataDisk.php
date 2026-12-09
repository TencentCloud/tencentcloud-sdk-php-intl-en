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
namespace TencentCloud\Thpc\V20230321\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Workspace data disk configuration
 *
 * @method string getDiskType() Obtain Data disk type. For restrictions on data disk types, see [Storage Overview](https://www.tencentcloud.com/document/product/213/4952?from_cn_redirect=1). Valid values: <br />
<li>
  LOCAL_BASIC: local disk<br />
  <li>
    LOCAL_SSD: local SSD disk<br />
    <li>
      LOCAL_NVME: local NVME disk, which is strongly associated with InstanceType and cannot be specified<br />
      <li>
        LOCAL_PRO: local HDD disk, which is strongly associated with InstanceType and cannot be specified<br />
        <li>
          CLOUD_BASIC: basic cloud disk<br />
          <li>
            CLOUD_PREMIUM: premium cloud disk<br />
            <li>
              CLOUD_SSD: SSD cloud disk<br />
              <li>
                CLOUD_HSSD: enhanced SSD cloud disk<br />
                <li>
                  CLOUD_TSSD: ultra-fast SSD cloud disk<br />
                  <li>
                    CLOUD_BSSD: general-purpose SSD cloud disk<br /><br />Default value: LOCAL_BASIC.<br /><br />This parameter is invalid for the `ResizeInstanceDisk` API.
                  </li>
                </li>
              </li>
            </li>
          </li>
        </li>
      </li>
    </li>
  </li>
</li>
 * @method void setDiskType(string $DiskType) Set Data disk type. For restrictions on data disk types, see [Storage Overview](https://www.tencentcloud.com/document/product/213/4952?from_cn_redirect=1). Valid values: <br />
<li>
  LOCAL_BASIC: local disk<br />
  <li>
    LOCAL_SSD: local SSD disk<br />
    <li>
      LOCAL_NVME: local NVME disk, which is strongly associated with InstanceType and cannot be specified<br />
      <li>
        LOCAL_PRO: local HDD disk, which is strongly associated with InstanceType and cannot be specified<br />
        <li>
          CLOUD_BASIC: basic cloud disk<br />
          <li>
            CLOUD_PREMIUM: premium cloud disk<br />
            <li>
              CLOUD_SSD: SSD cloud disk<br />
              <li>
                CLOUD_HSSD: enhanced SSD cloud disk<br />
                <li>
                  CLOUD_TSSD: ultra-fast SSD cloud disk<br />
                  <li>
                    CLOUD_BSSD: general-purpose SSD cloud disk<br /><br />Default value: LOCAL_BASIC.<br /><br />This parameter is invalid for the `ResizeInstanceDisk` API.
                  </li>
                </li>
              </li>
            </li>
          </li>
        </li>
      </li>
    </li>
  </li>
</li>
 * @method string getDiskId() Obtain Data disk
 * @method void setDiskId(string $DiskId) Set Data disk
 * @method integer getDiskSize() Obtain Data disk size, in the unit of GB. The minimum adjustment step is 10 GB. The value range varies by data disk type. For specific limits, see [Storage Overview](https://www.tencentcloud.com/document/product/213/4952?from_cn_redirect=1). The default value is 0, indicating that no data disk is purchased. For more limits, see the product documentation.
 * @method void setDiskSize(integer $DiskSize) Set Data disk size, in the unit of GB. The minimum adjustment step is 10 GB. The value range varies by data disk type. For specific limits, see [Storage Overview](https://www.tencentcloud.com/document/product/213/4952?from_cn_redirect=1). The default value is 0, indicating that no data disk is purchased. For more limits, see the product documentation.
 * @method boolean getDeleteWithInstance() Obtain Indicates whether the data disk is terminated along with the instance. Valid values:
<li>TRUE: The data disk is terminated when the instance is terminated. Only postpaid hourly cloud disks are supported.</li>
<li>
  FALSE: The data disk is retained when the instance is terminated.<br />
  Default value: TRUE.<br />
  This parameter is currently only used for the `RunInstances` API.
</li>
 * @method void setDeleteWithInstance(boolean $DeleteWithInstance) Set Indicates whether the data disk is terminated along with the instance. Valid values:
<li>TRUE: The data disk is terminated when the instance is terminated. Only postpaid hourly cloud disks are supported.</li>
<li>
  FALSE: The data disk is retained when the instance is terminated.<br />
  Default value: TRUE.<br />
  This parameter is currently only used for the `RunInstances` API.
</li>
 * @method string getSnapshotId() Obtain Data disk snapshot ID. The size of the selected data disk snapshot must be smaller than the data disk size.
 * @method void setSnapshotId(string $SnapshotId) Set Data disk snapshot ID. The size of the selected data disk snapshot must be smaller than the data disk size.
 * @method boolean getEncrypt() Obtain Indicates whether the data disk is encrypted. Valid values:
<li>true: encrypted</li>
<li>
  false: not encrypted<br />
  Default value: false.<br />
  This parameter is currently only used for the `RunInstances` API.
</li>
 * @method void setEncrypt(boolean $Encrypt) Set Indicates whether the data disk is encrypted. Valid values:
<li>true: encrypted</li>
<li>
  false: not encrypted<br />
  Default value: false.<br />
  This parameter is currently only used for the `RunInstances` API.
</li>
 * @method string getKmsKeyId() Obtain ID of the custom CMK, which is a UUID or a string similar to kms-abcd1234. It is used to encrypt cloud disks.

This parameter is currently only used for the `CreateWorkspaces` API.
 * @method void setKmsKeyId(string $KmsKeyId) Set ID of the custom CMK, which is a UUID or a string similar to kms-abcd1234. It is used to encrypt cloud disks.

This parameter is currently only used for the `CreateWorkspaces` API.
 * @method integer getThroughputPerformance() Obtain Cloud disk performance, in MB/s.
 * @method void setThroughputPerformance(integer $ThroughputPerformance) Set Cloud disk performance, in MB/s.
 * @method boolean getBurstPerformance() Obtain Burst performance

Note: This feature is in beta.
 * @method void setBurstPerformance(boolean $BurstPerformance) Set Burst performance

Note: This feature is in beta.
 */
class SpaceDataDisk extends AbstractModel
{
    /**
     * @var string Data disk type. For restrictions on data disk types, see [Storage Overview](https://www.tencentcloud.com/document/product/213/4952?from_cn_redirect=1). Valid values: <br />
<li>
  LOCAL_BASIC: local disk<br />
  <li>
    LOCAL_SSD: local SSD disk<br />
    <li>
      LOCAL_NVME: local NVME disk, which is strongly associated with InstanceType and cannot be specified<br />
      <li>
        LOCAL_PRO: local HDD disk, which is strongly associated with InstanceType and cannot be specified<br />
        <li>
          CLOUD_BASIC: basic cloud disk<br />
          <li>
            CLOUD_PREMIUM: premium cloud disk<br />
            <li>
              CLOUD_SSD: SSD cloud disk<br />
              <li>
                CLOUD_HSSD: enhanced SSD cloud disk<br />
                <li>
                  CLOUD_TSSD: ultra-fast SSD cloud disk<br />
                  <li>
                    CLOUD_BSSD: general-purpose SSD cloud disk<br /><br />Default value: LOCAL_BASIC.<br /><br />This parameter is invalid for the `ResizeInstanceDisk` API.
                  </li>
                </li>
              </li>
            </li>
          </li>
        </li>
      </li>
    </li>
  </li>
</li>
     */
    public $DiskType;

    /**
     * @var string Data disk
     */
    public $DiskId;

    /**
     * @var integer Data disk size, in the unit of GB. The minimum adjustment step is 10 GB. The value range varies by data disk type. For specific limits, see [Storage Overview](https://www.tencentcloud.com/document/product/213/4952?from_cn_redirect=1). The default value is 0, indicating that no data disk is purchased. For more limits, see the product documentation.
     */
    public $DiskSize;

    /**
     * @var boolean Indicates whether the data disk is terminated along with the instance. Valid values:
<li>TRUE: The data disk is terminated when the instance is terminated. Only postpaid hourly cloud disks are supported.</li>
<li>
  FALSE: The data disk is retained when the instance is terminated.<br />
  Default value: TRUE.<br />
  This parameter is currently only used for the `RunInstances` API.
</li>
     */
    public $DeleteWithInstance;

    /**
     * @var string Data disk snapshot ID. The size of the selected data disk snapshot must be smaller than the data disk size.
     */
    public $SnapshotId;

    /**
     * @var boolean Indicates whether the data disk is encrypted. Valid values:
<li>true: encrypted</li>
<li>
  false: not encrypted<br />
  Default value: false.<br />
  This parameter is currently only used for the `RunInstances` API.
</li>
     */
    public $Encrypt;

    /**
     * @var string ID of the custom CMK, which is a UUID or a string similar to kms-abcd1234. It is used to encrypt cloud disks.

This parameter is currently only used for the `CreateWorkspaces` API.
     */
    public $KmsKeyId;

    /**
     * @var integer Cloud disk performance, in MB/s.
     */
    public $ThroughputPerformance;

    /**
     * @var boolean Burst performance

Note: This feature is in beta.
     */
    public $BurstPerformance;

    /**
     * @param string $DiskType Data disk type. For restrictions on data disk types, see [Storage Overview](https://www.tencentcloud.com/document/product/213/4952?from_cn_redirect=1). Valid values: <br />
<li>
  LOCAL_BASIC: local disk<br />
  <li>
    LOCAL_SSD: local SSD disk<br />
    <li>
      LOCAL_NVME: local NVME disk, which is strongly associated with InstanceType and cannot be specified<br />
      <li>
        LOCAL_PRO: local HDD disk, which is strongly associated with InstanceType and cannot be specified<br />
        <li>
          CLOUD_BASIC: basic cloud disk<br />
          <li>
            CLOUD_PREMIUM: premium cloud disk<br />
            <li>
              CLOUD_SSD: SSD cloud disk<br />
              <li>
                CLOUD_HSSD: enhanced SSD cloud disk<br />
                <li>
                  CLOUD_TSSD: ultra-fast SSD cloud disk<br />
                  <li>
                    CLOUD_BSSD: general-purpose SSD cloud disk<br /><br />Default value: LOCAL_BASIC.<br /><br />This parameter is invalid for the `ResizeInstanceDisk` API.
                  </li>
                </li>
              </li>
            </li>
          </li>
        </li>
      </li>
    </li>
  </li>
</li>
     * @param string $DiskId Data disk
     * @param integer $DiskSize Data disk size, in the unit of GB. The minimum adjustment step is 10 GB. The value range varies by data disk type. For specific limits, see [Storage Overview](https://www.tencentcloud.com/document/product/213/4952?from_cn_redirect=1). The default value is 0, indicating that no data disk is purchased. For more limits, see the product documentation.
     * @param boolean $DeleteWithInstance Indicates whether the data disk is terminated along with the instance. Valid values:
<li>TRUE: The data disk is terminated when the instance is terminated. Only postpaid hourly cloud disks are supported.</li>
<li>
  FALSE: The data disk is retained when the instance is terminated.<br />
  Default value: TRUE.<br />
  This parameter is currently only used for the `RunInstances` API.
</li>
     * @param string $SnapshotId Data disk snapshot ID. The size of the selected data disk snapshot must be smaller than the data disk size.
     * @param boolean $Encrypt Indicates whether the data disk is encrypted. Valid values:
<li>true: encrypted</li>
<li>
  false: not encrypted<br />
  Default value: false.<br />
  This parameter is currently only used for the `RunInstances` API.
</li>
     * @param string $KmsKeyId ID of the custom CMK, which is a UUID or a string similar to kms-abcd1234. It is used to encrypt cloud disks.

This parameter is currently only used for the `CreateWorkspaces` API.
     * @param integer $ThroughputPerformance Cloud disk performance, in MB/s.
     * @param boolean $BurstPerformance Burst performance

Note: This feature is in beta.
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
        if (array_key_exists("DiskType",$param) and $param["DiskType"] !== null) {
            $this->DiskType = $param["DiskType"];
        }

        if (array_key_exists("DiskId",$param) and $param["DiskId"] !== null) {
            $this->DiskId = $param["DiskId"];
        }

        if (array_key_exists("DiskSize",$param) and $param["DiskSize"] !== null) {
            $this->DiskSize = $param["DiskSize"];
        }

        if (array_key_exists("DeleteWithInstance",$param) and $param["DeleteWithInstance"] !== null) {
            $this->DeleteWithInstance = $param["DeleteWithInstance"];
        }

        if (array_key_exists("SnapshotId",$param) and $param["SnapshotId"] !== null) {
            $this->SnapshotId = $param["SnapshotId"];
        }

        if (array_key_exists("Encrypt",$param) and $param["Encrypt"] !== null) {
            $this->Encrypt = $param["Encrypt"];
        }

        if (array_key_exists("KmsKeyId",$param) and $param["KmsKeyId"] !== null) {
            $this->KmsKeyId = $param["KmsKeyId"];
        }

        if (array_key_exists("ThroughputPerformance",$param) and $param["ThroughputPerformance"] !== null) {
            $this->ThroughputPerformance = $param["ThroughputPerformance"];
        }

        if (array_key_exists("BurstPerformance",$param) and $param["BurstPerformance"] !== null) {
            $this->BurstPerformance = $param["BurstPerformance"];
        }
    }
}
