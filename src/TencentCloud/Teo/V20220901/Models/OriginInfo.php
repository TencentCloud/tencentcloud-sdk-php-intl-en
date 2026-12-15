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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Acceleration domain name origin server information.
 *
 * @method string getOriginType() Obtain <p>Origin server type. Valid values:</p><li>IP_DOMAIN: IPV4, IPV6, or domain name origin server;</li><li>COS: Tencent Cloud COS object storage origin server;</li><li>AWS_S3: AWS S3 object storage origin server;</li><li>ORIGIN_GROUP: Origin server group type origin server;</li><li>VOD: Video on Demand;</li><li>SPACE: Origin server offload, currently available only to allowlisted users;</li><li>LB: Load balancer, currently available only to allowlisted users.</li>
 * @method void setOriginType(string $OriginType) Set <p>Origin server type. Valid values:</p><li>IP_DOMAIN: IPV4, IPV6, or domain name origin server;</li><li>COS: Tencent Cloud COS object storage origin server;</li><li>AWS_S3: AWS S3 object storage origin server;</li><li>ORIGIN_GROUP: Origin server group type origin server;</li><li>VOD: Video on Demand;</li><li>SPACE: Origin server offload, currently available only to allowlisted users;</li><li>LB: Load balancer, currently available only to allowlisted users.</li>
 * @method string getOrigin() Obtain <p>Origin server address. The value varies depending on the value of OriginType:</p><li>When OriginType = IP_DOMAIN, this parameter is an IPv4, IPv6 address, or domain name;</li><li>When OriginType = COS, this parameter is the access domain name of the COS bucket;</li><li>When OriginType = AWS_S3, this parameter is the access domain name of the S3 bucket;</li><li>When OriginType = ORIGIN_GROUP, this parameter is the origin server group ID; Cross-site referencing of origin server group IDs from other sites is supported;</li><li>When OriginType = VOD, this parameter is the Video on Demand application ID;</li><li>When OriginType = LB, this parameter is the load balancer instance ID, and this feature is currently available only to allowlisted users; Cross-site referencing of load balancer instance IDs from other sites is supported;</li><li>When OriginType = SPACE, this parameter is the origin server offload space ID, and this feature is currently available only to allowlisted users.</li>
 * @method void setOrigin(string $Origin) Set <p>Origin server address. The value varies depending on the value of OriginType:</p><li>When OriginType = IP_DOMAIN, this parameter is an IPv4, IPv6 address, or domain name;</li><li>When OriginType = COS, this parameter is the access domain name of the COS bucket;</li><li>When OriginType = AWS_S3, this parameter is the access domain name of the S3 bucket;</li><li>When OriginType = ORIGIN_GROUP, this parameter is the origin server group ID; Cross-site referencing of origin server group IDs from other sites is supported;</li><li>When OriginType = VOD, this parameter is the Video on Demand application ID;</li><li>When OriginType = LB, this parameter is the load balancer instance ID, and this feature is currently available only to allowlisted users; Cross-site referencing of load balancer instance IDs from other sites is supported;</li><li>When OriginType = SPACE, this parameter is the origin server offload space ID, and this feature is currently available only to allowlisted users.</li>
 * @method string getBackupOrigin() Obtain <p>Backup origin server group ID. This parameter takes effect only when OriginType = ORIGIN_GROUP. This field is a legacy feature. After it is called, configuration cannot be modified in the console. To use this feature, submit a ticket for consultation.</p>
 * @method void setBackupOrigin(string $BackupOrigin) Set <p>Backup origin server group ID. This parameter takes effect only when OriginType = ORIGIN_GROUP. This field is a legacy feature. After it is called, configuration cannot be modified in the console. To use this feature, submit a ticket for consultation.</p>
 * @method string getPrivateAccess() Obtain <p>Specifies whether access to private object storage origin servers is allowed. This parameter takes effect only when OriginType = COS or AWS_S3. Valid values:</p><li>on: Use private authentication;</li><li>off: Do not use private authentication.</li>If this field is not specified, the default value 'off' will be used.
 * @method void setPrivateAccess(string $PrivateAccess) Set <p>Specifies whether access to private object storage origin servers is allowed. This parameter takes effect only when OriginType = COS or AWS_S3. Valid values:</p><li>on: Use private authentication;</li><li>off: Do not use private authentication.</li>If this field is not specified, the default value 'off' will be used.
 * @method array getPrivateParameters() Obtain <p>Private authentication parameter. This parameter takes effect only when PrivateAccess = on.</p>
 * @method void setPrivateParameters(array $PrivateParameters) Set <p>Private authentication parameter. This parameter takes effect only when PrivateAccess = on.</p>
 * @method string getHostHeader() Obtain <p>Custom origin-pull HOST header. This parameter takes effect only when OriginType = IP_DOMAIN. When OriginType is another origin server type, this parameter is not required and will cause an error if passed.<br>When OriginType = COS or AWS_S3, the origin-pull HOST header will be the same as the origin server domain name.<br>When OriginType = ORIGIN_GROUP, the origin-pull HOST header follows the configuration within the origin server group. If not configured, it defaults to the acceleration domain name.<br>When OriginType = VOD or SPACE, this header does not need to be configured and takes effect based on the corresponding origin-pull domain name.</p>
 * @method void setHostHeader(string $HostHeader) Set <p>Custom origin-pull HOST header. This parameter takes effect only when OriginType = IP_DOMAIN. When OriginType is another origin server type, this parameter is not required and will cause an error if passed.<br>When OriginType = COS or AWS_S3, the origin-pull HOST header will be the same as the origin server domain name.<br>When OriginType = ORIGIN_GROUP, the origin-pull HOST header follows the configuration within the origin server group. If not configured, it defaults to the acceleration domain name.<br>When OriginType = VOD or SPACE, this header does not need to be configured and takes effect based on the corresponding origin-pull domain name.</p>
 * @method integer getVodeoSubAppId() Obtain <p>VODEO sub-application ID. This parameter is required when OriginType = VODEO.</p>
 * @method void setVodeoSubAppId(integer $VodeoSubAppId) Set <p>VODEO sub-application ID. This parameter is required when OriginType = VODEO.</p>
 * @method string getVodeoDistributionRange() Obtain <p>VODEO distribution scope. This parameter is required when OriginType = VODEO. Valid values:</p><li>All: All buckets under the current application;</li> <li>Bucket: A specified bucket.</li>
 * @method void setVodeoDistributionRange(string $VodeoDistributionRange) Set <p>VODEO distribution scope. This parameter is required when OriginType = VODEO. Valid values:</p><li>All: All buckets under the current application;</li> <li>Bucket: A specified bucket.</li>
 * @method string getVodeoBucketId() Obtain <p>VODEO bucket ID. This parameter is required when OriginType = VODEO and VodeoDistributionRange = Bucket.</p>
 * @method void setVodeoBucketId(string $VodeoBucketId) Set <p>VODEO bucket ID. This parameter is required when OriginType = VODEO and VodeoDistributionRange = Bucket.</p>
 * @method string getVodOriginScope() Obtain <p>Video on Demand origin-pull scope. This parameter takes effect when OriginType = VOD. Valid values:<li>all: All files within the Video on Demand application corresponding to the current origin server;</li><li>bucket: Files within a specified bucket under the Video on Demand application corresponding to the current origin server. The bucket is specified by the parameter VodBucketId.</li>If this field is not specified, the default value 'all' will be used.</p>
 * @method void setVodOriginScope(string $VodOriginScope) Set <p>Video on Demand origin-pull scope. This parameter takes effect when OriginType = VOD. Valid values:<li>all: All files within the Video on Demand application corresponding to the current origin server;</li><li>bucket: Files within a specified bucket under the Video on Demand application corresponding to the current origin server. The bucket is specified by the parameter VodBucketId.</li>If this field is not specified, the default value 'all' will be used.</p>
 * @method string getVodBucketId() Obtain <p>VOD bucket ID. This parameter is required when OriginType = VOD and VodOriginScope = bucket. Data source: storage ID of the bucket under the Video on Demand professional edition application.</p>
 * @method void setVodBucketId(string $VodBucketId) Set <p>VOD bucket ID. This parameter is required when OriginType = VOD and VodOriginScope = bucket. Data source: storage ID of the bucket under the Video on Demand professional edition application.</p>
 */
class OriginInfo extends AbstractModel
{
    /**
     * @var string <p>Origin server type. Valid values:</p><li>IP_DOMAIN: IPV4, IPV6, or domain name origin server;</li><li>COS: Tencent Cloud COS object storage origin server;</li><li>AWS_S3: AWS S3 object storage origin server;</li><li>ORIGIN_GROUP: Origin server group type origin server;</li><li>VOD: Video on Demand;</li><li>SPACE: Origin server offload, currently available only to allowlisted users;</li><li>LB: Load balancer, currently available only to allowlisted users.</li>
     */
    public $OriginType;

    /**
     * @var string <p>Origin server address. The value varies depending on the value of OriginType:</p><li>When OriginType = IP_DOMAIN, this parameter is an IPv4, IPv6 address, or domain name;</li><li>When OriginType = COS, this parameter is the access domain name of the COS bucket;</li><li>When OriginType = AWS_S3, this parameter is the access domain name of the S3 bucket;</li><li>When OriginType = ORIGIN_GROUP, this parameter is the origin server group ID; Cross-site referencing of origin server group IDs from other sites is supported;</li><li>When OriginType = VOD, this parameter is the Video on Demand application ID;</li><li>When OriginType = LB, this parameter is the load balancer instance ID, and this feature is currently available only to allowlisted users; Cross-site referencing of load balancer instance IDs from other sites is supported;</li><li>When OriginType = SPACE, this parameter is the origin server offload space ID, and this feature is currently available only to allowlisted users.</li>
     */
    public $Origin;

    /**
     * @var string <p>Backup origin server group ID. This parameter takes effect only when OriginType = ORIGIN_GROUP. This field is a legacy feature. After it is called, configuration cannot be modified in the console. To use this feature, submit a ticket for consultation.</p>
     */
    public $BackupOrigin;

    /**
     * @var string <p>Specifies whether access to private object storage origin servers is allowed. This parameter takes effect only when OriginType = COS or AWS_S3. Valid values:</p><li>on: Use private authentication;</li><li>off: Do not use private authentication.</li>If this field is not specified, the default value 'off' will be used.
     */
    public $PrivateAccess;

    /**
     * @var array <p>Private authentication parameter. This parameter takes effect only when PrivateAccess = on.</p>
     */
    public $PrivateParameters;

    /**
     * @var string <p>Custom origin-pull HOST header. This parameter takes effect only when OriginType = IP_DOMAIN. When OriginType is another origin server type, this parameter is not required and will cause an error if passed.<br>When OriginType = COS or AWS_S3, the origin-pull HOST header will be the same as the origin server domain name.<br>When OriginType = ORIGIN_GROUP, the origin-pull HOST header follows the configuration within the origin server group. If not configured, it defaults to the acceleration domain name.<br>When OriginType = VOD or SPACE, this header does not need to be configured and takes effect based on the corresponding origin-pull domain name.</p>
     */
    public $HostHeader;

    /**
     * @var integer <p>VODEO sub-application ID. This parameter is required when OriginType = VODEO.</p>
     * @deprecated
     */
    public $VodeoSubAppId;

    /**
     * @var string <p>VODEO distribution scope. This parameter is required when OriginType = VODEO. Valid values:</p><li>All: All buckets under the current application;</li> <li>Bucket: A specified bucket.</li>
     * @deprecated
     */
    public $VodeoDistributionRange;

    /**
     * @var string <p>VODEO bucket ID. This parameter is required when OriginType = VODEO and VodeoDistributionRange = Bucket.</p>
     * @deprecated
     */
    public $VodeoBucketId;

    /**
     * @var string <p>Video on Demand origin-pull scope. This parameter takes effect when OriginType = VOD. Valid values:<li>all: All files within the Video on Demand application corresponding to the current origin server;</li><li>bucket: Files within a specified bucket under the Video on Demand application corresponding to the current origin server. The bucket is specified by the parameter VodBucketId.</li>If this field is not specified, the default value 'all' will be used.</p>
     */
    public $VodOriginScope;

    /**
     * @var string <p>VOD bucket ID. This parameter is required when OriginType = VOD and VodOriginScope = bucket. Data source: storage ID of the bucket under the Video on Demand professional edition application.</p>
     */
    public $VodBucketId;

    /**
     * @param string $OriginType <p>Origin server type. Valid values:</p><li>IP_DOMAIN: IPV4, IPV6, or domain name origin server;</li><li>COS: Tencent Cloud COS object storage origin server;</li><li>AWS_S3: AWS S3 object storage origin server;</li><li>ORIGIN_GROUP: Origin server group type origin server;</li><li>VOD: Video on Demand;</li><li>SPACE: Origin server offload, currently available only to allowlisted users;</li><li>LB: Load balancer, currently available only to allowlisted users.</li>
     * @param string $Origin <p>Origin server address. The value varies depending on the value of OriginType:</p><li>When OriginType = IP_DOMAIN, this parameter is an IPv4, IPv6 address, or domain name;</li><li>When OriginType = COS, this parameter is the access domain name of the COS bucket;</li><li>When OriginType = AWS_S3, this parameter is the access domain name of the S3 bucket;</li><li>When OriginType = ORIGIN_GROUP, this parameter is the origin server group ID; Cross-site referencing of origin server group IDs from other sites is supported;</li><li>When OriginType = VOD, this parameter is the Video on Demand application ID;</li><li>When OriginType = LB, this parameter is the load balancer instance ID, and this feature is currently available only to allowlisted users; Cross-site referencing of load balancer instance IDs from other sites is supported;</li><li>When OriginType = SPACE, this parameter is the origin server offload space ID, and this feature is currently available only to allowlisted users.</li>
     * @param string $BackupOrigin <p>Backup origin server group ID. This parameter takes effect only when OriginType = ORIGIN_GROUP. This field is a legacy feature. After it is called, configuration cannot be modified in the console. To use this feature, submit a ticket for consultation.</p>
     * @param string $PrivateAccess <p>Specifies whether access to private object storage origin servers is allowed. This parameter takes effect only when OriginType = COS or AWS_S3. Valid values:</p><li>on: Use private authentication;</li><li>off: Do not use private authentication.</li>If this field is not specified, the default value 'off' will be used.
     * @param array $PrivateParameters <p>Private authentication parameter. This parameter takes effect only when PrivateAccess = on.</p>
     * @param string $HostHeader <p>Custom origin-pull HOST header. This parameter takes effect only when OriginType = IP_DOMAIN. When OriginType is another origin server type, this parameter is not required and will cause an error if passed.<br>When OriginType = COS or AWS_S3, the origin-pull HOST header will be the same as the origin server domain name.<br>When OriginType = ORIGIN_GROUP, the origin-pull HOST header follows the configuration within the origin server group. If not configured, it defaults to the acceleration domain name.<br>When OriginType = VOD or SPACE, this header does not need to be configured and takes effect based on the corresponding origin-pull domain name.</p>
     * @param integer $VodeoSubAppId <p>VODEO sub-application ID. This parameter is required when OriginType = VODEO.</p>
     * @param string $VodeoDistributionRange <p>VODEO distribution scope. This parameter is required when OriginType = VODEO. Valid values:</p><li>All: All buckets under the current application;</li> <li>Bucket: A specified bucket.</li>
     * @param string $VodeoBucketId <p>VODEO bucket ID. This parameter is required when OriginType = VODEO and VodeoDistributionRange = Bucket.</p>
     * @param string $VodOriginScope <p>Video on Demand origin-pull scope. This parameter takes effect when OriginType = VOD. Valid values:<li>all: All files within the Video on Demand application corresponding to the current origin server;</li><li>bucket: Files within a specified bucket under the Video on Demand application corresponding to the current origin server. The bucket is specified by the parameter VodBucketId.</li>If this field is not specified, the default value 'all' will be used.</p>
     * @param string $VodBucketId <p>VOD bucket ID. This parameter is required when OriginType = VOD and VodOriginScope = bucket. Data source: storage ID of the bucket under the Video on Demand professional edition application.</p>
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
        if (array_key_exists("OriginType",$param) and $param["OriginType"] !== null) {
            $this->OriginType = $param["OriginType"];
        }

        if (array_key_exists("Origin",$param) and $param["Origin"] !== null) {
            $this->Origin = $param["Origin"];
        }

        if (array_key_exists("BackupOrigin",$param) and $param["BackupOrigin"] !== null) {
            $this->BackupOrigin = $param["BackupOrigin"];
        }

        if (array_key_exists("PrivateAccess",$param) and $param["PrivateAccess"] !== null) {
            $this->PrivateAccess = $param["PrivateAccess"];
        }

        if (array_key_exists("PrivateParameters",$param) and $param["PrivateParameters"] !== null) {
            $this->PrivateParameters = [];
            foreach ($param["PrivateParameters"] as $key => $value){
                $obj = new PrivateParameter();
                $obj->deserialize($value);
                array_push($this->PrivateParameters, $obj);
            }
        }

        if (array_key_exists("HostHeader",$param) and $param["HostHeader"] !== null) {
            $this->HostHeader = $param["HostHeader"];
        }

        if (array_key_exists("VodeoSubAppId",$param) and $param["VodeoSubAppId"] !== null) {
            $this->VodeoSubAppId = $param["VodeoSubAppId"];
        }

        if (array_key_exists("VodeoDistributionRange",$param) and $param["VodeoDistributionRange"] !== null) {
            $this->VodeoDistributionRange = $param["VodeoDistributionRange"];
        }

        if (array_key_exists("VodeoBucketId",$param) and $param["VodeoBucketId"] !== null) {
            $this->VodeoBucketId = $param["VodeoBucketId"];
        }

        if (array_key_exists("VodOriginScope",$param) and $param["VodOriginScope"] !== null) {
            $this->VodOriginScope = $param["VodOriginScope"];
        }

        if (array_key_exists("VodBucketId",$param) and $param["VodBucketId"] !== null) {
            $this->VodBucketId = $param["VodBucketId"];
        }
    }
}
