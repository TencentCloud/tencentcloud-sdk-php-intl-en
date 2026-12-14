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
namespace TencentCloud\Vod\V20180717\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateKnowledgeBase request structure.
 *
 * @method integer getSubAppId() Obtain <p>VOD <a href="https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1">application</a> ID. For customers who activated VOD on or after December 25, 2023, this field must be set to the application ID when accessing resources in a VOD application (whether the default application or a newly created application).</p>
 * @method void setSubAppId(integer $SubAppId) Set <p>VOD <a href="https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1">application</a> ID. For customers who activated VOD on or after December 25, 2023, this field must be set to the application ID when accessing resources in a VOD application (whether the default application or a newly created application).</p>
 * @method string getName() Obtain <p>Knowledge base name. Length limit: 1-64 characters.</p>
 * @method void setName(string $Name) Set <p>Knowledge base name. Length limit: 1-64 characters.</p>
 * @method string getDescription() Obtain <p>Knowledge base description. Length limit: up to 256 characters.</p>
 * @method void setDescription(string $Description) Set <p>Knowledge base description. Length limit: up to 256 characters.</p>
 * @method string getIndexType() Obtain <p>Index type of the knowledge base.</p><p>Valid values:</p><ul><li>Semantic: Semantic index</li><li>DNA: DNA index</li></ul><p>Default value: Semantic</p>
 * @method void setIndexType(string $IndexType) Set <p>Index type of the knowledge base.</p><p>Valid values:</p><ul><li>Semantic: Semantic index</li><li>DNA: DNA index</li></ul><p>Default value: Semantic</p>
 * @method string getMediaType() Obtain <p>Media types allowed for ingestion.</p><p>Valid values:</p><ul><li>Video: Video</li><li>Image: Image</li></ul><p>Default value: Video</p>
 * @method void setMediaType(string $MediaType) Set <p>Media types allowed for ingestion.</p><p>Valid values:</p><ul><li>Video: Video</li><li>Image: Image</li></ul><p>Default value: Video</p>
 */
class CreateKnowledgeBaseRequest extends AbstractModel
{
    /**
     * @var integer <p>VOD <a href="https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1">application</a> ID. For customers who activated VOD on or after December 25, 2023, this field must be set to the application ID when accessing resources in a VOD application (whether the default application or a newly created application).</p>
     */
    public $SubAppId;

    /**
     * @var string <p>Knowledge base name. Length limit: 1-64 characters.</p>
     */
    public $Name;

    /**
     * @var string <p>Knowledge base description. Length limit: up to 256 characters.</p>
     */
    public $Description;

    /**
     * @var string <p>Index type of the knowledge base.</p><p>Valid values:</p><ul><li>Semantic: Semantic index</li><li>DNA: DNA index</li></ul><p>Default value: Semantic</p>
     */
    public $IndexType;

    /**
     * @var string <p>Media types allowed for ingestion.</p><p>Valid values:</p><ul><li>Video: Video</li><li>Image: Image</li></ul><p>Default value: Video</p>
     */
    public $MediaType;

    /**
     * @param integer $SubAppId <p>VOD <a href="https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1">application</a> ID. For customers who activated VOD on or after December 25, 2023, this field must be set to the application ID when accessing resources in a VOD application (whether the default application or a newly created application).</p>
     * @param string $Name <p>Knowledge base name. Length limit: 1-64 characters.</p>
     * @param string $Description <p>Knowledge base description. Length limit: up to 256 characters.</p>
     * @param string $IndexType <p>Index type of the knowledge base.</p><p>Valid values:</p><ul><li>Semantic: Semantic index</li><li>DNA: DNA index</li></ul><p>Default value: Semantic</p>
     * @param string $MediaType <p>Media types allowed for ingestion.</p><p>Valid values:</p><ul><li>Video: Video</li><li>Image: Image</li></ul><p>Default value: Video</p>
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

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("IndexType",$param) and $param["IndexType"] !== null) {
            $this->IndexType = $param["IndexType"];
        }

        if (array_key_exists("MediaType",$param) and $param["MediaType"] !== null) {
            $this->MediaType = $param["MediaType"];
        }
    }
}
