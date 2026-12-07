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
 * SearchMediaBySemantics request structure.
 *
 * @method integer getSubAppId() Obtain <p><b>VOD <a href="https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1">application</a> ID. Customers who activate VOD on or after December 25, 2023 must set this field to the application ID when accessing resources in a VOD application (whether the default application or a newly created application).</b></p>
 * @method void setSubAppId(integer $SubAppId) Set <p><b>VOD <a href="https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1">application</a> ID. Customers who activate VOD on or after December 25, 2023 must set this field to the application ID when accessing resources in a VOD application (whether the default application or a newly created application).</b></p>
 * @method string getText() Obtain <p>Content to search for</p>
 * @method void setText(string $Text) Set <p>Content to search for</p>
 * @method string getFileId() Obtain <p>Image FileId to search for.</p><p>Input restriction: The media asset must be of the <strong>image</strong> type, and this parameter, <code>Text</code>, and <code>Url</code> are <strong>mutually exclusive and only one of them can be specified</strong>.</p>
 * @method void setFileId(string $FileId) Set <p>Image FileId to search for.</p><p>Input restriction: The media asset must be of the <strong>image</strong> type, and this parameter, <code>Text</code>, and <code>Url</code> are <strong>mutually exclusive and only one of them can be specified</strong>.</p>
 * @method string getUrl() Obtain <p>Image Url to search for.</p><p>Input restriction: The Url must point to an <strong>image</strong>, and this parameter, <code>Text</code>, and <code>FileId</code> are <strong>mutually exclusive and only one of them can be specified</strong>.</p>
 * @method void setUrl(string $Url) Set <p>Image Url to search for.</p><p>Input restriction: The Url must point to an <strong>image</strong>, and this parameter, <code>Text</code>, and <code>FileId</code> are <strong>mutually exclusive and only one of them can be specified</strong>.</p>
 * @method string getKnowledgeBaseId() Obtain <p>Knowledge base ID. If this parameter is left empty, the default knowledge base is used.</p>
 * @method void setKnowledgeBaseId(string $KnowledgeBaseId) Set <p>Knowledge base ID. If this parameter is left empty, the default knowledge base is used.</p>
 * @method integer getLimit() Obtain <p>Number of records to return. Default value: 20.</p><p>Value range: [1, 100]</p>
 * @method void setLimit(integer $Limit) Set <p>Number of records to return. Default value: 20.</p><p>Value range: [1, 100]</p>
 * @method array getCategories() Obtain <p>File type. Match any element in the set: <li>Video: video file</li> <li>Audio: audio file</li> <li>Image: image file</li></p>
 * @method void setCategories(array $Categories) Set <p>File type. Match any element in the set: <li>Video: video file</li> <li>Audio: audio file</li> <li>Image: image file</li></p>
 * @method array getClassIds() Obtain <p>Set of category IDs. Match the categories with the specified IDs and all their subcategories.</p><li>Array length limit: 10.</li>
 * @method void setClassIds(array $ClassIds) Set <p>Set of category IDs. Match the categories with the specified IDs and all their subcategories.</p><li>Array length limit: 10.</li>
 * @method array getTags() Obtain <p>Set of tags. Match any element in the set.</p><p>Input restriction: Length limit of a single tag: 32 characters. Array length limit: 16.</p>
 * @method void setTags(array $Tags) Set <p>Set of tags. Match any element in the set.</p><p>Input restriction: Length limit of a single tag: 32 characters. Array length limit: 16.</p>
 * @method array getPersons() Obtain <p>Set of persons. Match segments where all the specified persons appear.</p><p>Input restriction: Array length limit: 16</p>
 * @method void setPersons(array $Persons) Set <p>Set of persons. Match segments where all the specified persons appear.</p><p>Input restriction: Array length limit: 16</p>
 * @method array getTaskTypes() Obtain <p>Type of task to search for. Valid values:</p><ul><li>AiAnalysis.DescriptionTask </li><li>SmartSubtitle.AsrFullTextTask</li></ul>
 * @method void setTaskTypes(array $TaskTypes) Set <p>Type of task to search for. Valid values:</p><ul><li>AiAnalysis.DescriptionTask </li><li>SmartSubtitle.AsrFullTextTask</li></ul>
 */
class SearchMediaBySemanticsRequest extends AbstractModel
{
    /**
     * @var integer <p><b>VOD <a href="https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1">application</a> ID. Customers who activate VOD on or after December 25, 2023 must set this field to the application ID when accessing resources in a VOD application (whether the default application or a newly created application).</b></p>
     */
    public $SubAppId;

    /**
     * @var string <p>Content to search for</p>
     */
    public $Text;

    /**
     * @var string <p>Image FileId to search for.</p><p>Input restriction: The media asset must be of the <strong>image</strong> type, and this parameter, <code>Text</code>, and <code>Url</code> are <strong>mutually exclusive and only one of them can be specified</strong>.</p>
     */
    public $FileId;

    /**
     * @var string <p>Image Url to search for.</p><p>Input restriction: The Url must point to an <strong>image</strong>, and this parameter, <code>Text</code>, and <code>FileId</code> are <strong>mutually exclusive and only one of them can be specified</strong>.</p>
     */
    public $Url;

    /**
     * @var string <p>Knowledge base ID. If this parameter is left empty, the default knowledge base is used.</p>
     */
    public $KnowledgeBaseId;

    /**
     * @var integer <p>Number of records to return. Default value: 20.</p><p>Value range: [1, 100]</p>
     */
    public $Limit;

    /**
     * @var array <p>File type. Match any element in the set: <li>Video: video file</li> <li>Audio: audio file</li> <li>Image: image file</li></p>
     */
    public $Categories;

    /**
     * @var array <p>Set of category IDs. Match the categories with the specified IDs and all their subcategories.</p><li>Array length limit: 10.</li>
     */
    public $ClassIds;

    /**
     * @var array <p>Set of tags. Match any element in the set.</p><p>Input restriction: Length limit of a single tag: 32 characters. Array length limit: 16.</p>
     */
    public $Tags;

    /**
     * @var array <p>Set of persons. Match segments where all the specified persons appear.</p><p>Input restriction: Array length limit: 16</p>
     */
    public $Persons;

    /**
     * @var array <p>Type of task to search for. Valid values:</p><ul><li>AiAnalysis.DescriptionTask </li><li>SmartSubtitle.AsrFullTextTask</li></ul>
     */
    public $TaskTypes;

    /**
     * @param integer $SubAppId <p><b>VOD <a href="https://www.tencentcloud.com/document/product/266/14574?from_cn_redirect=1">application</a> ID. Customers who activate VOD on or after December 25, 2023 must set this field to the application ID when accessing resources in a VOD application (whether the default application or a newly created application).</b></p>
     * @param string $Text <p>Content to search for</p>
     * @param string $FileId <p>Image FileId to search for.</p><p>Input restriction: The media asset must be of the <strong>image</strong> type, and this parameter, <code>Text</code>, and <code>Url</code> are <strong>mutually exclusive and only one of them can be specified</strong>.</p>
     * @param string $Url <p>Image Url to search for.</p><p>Input restriction: The Url must point to an <strong>image</strong>, and this parameter, <code>Text</code>, and <code>FileId</code> are <strong>mutually exclusive and only one of them can be specified</strong>.</p>
     * @param string $KnowledgeBaseId <p>Knowledge base ID. If this parameter is left empty, the default knowledge base is used.</p>
     * @param integer $Limit <p>Number of records to return. Default value: 20.</p><p>Value range: [1, 100]</p>
     * @param array $Categories <p>File type. Match any element in the set: <li>Video: video file</li> <li>Audio: audio file</li> <li>Image: image file</li></p>
     * @param array $ClassIds <p>Set of category IDs. Match the categories with the specified IDs and all their subcategories.</p><li>Array length limit: 10.</li>
     * @param array $Tags <p>Set of tags. Match any element in the set.</p><p>Input restriction: Length limit of a single tag: 32 characters. Array length limit: 16.</p>
     * @param array $Persons <p>Set of persons. Match segments where all the specified persons appear.</p><p>Input restriction: Array length limit: 16</p>
     * @param array $TaskTypes <p>Type of task to search for. Valid values:</p><ul><li>AiAnalysis.DescriptionTask </li><li>SmartSubtitle.AsrFullTextTask</li></ul>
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

        if (array_key_exists("Text",$param) and $param["Text"] !== null) {
            $this->Text = $param["Text"];
        }

        if (array_key_exists("FileId",$param) and $param["FileId"] !== null) {
            $this->FileId = $param["FileId"];
        }

        if (array_key_exists("Url",$param) and $param["Url"] !== null) {
            $this->Url = $param["Url"];
        }

        if (array_key_exists("KnowledgeBaseId",$param) and $param["KnowledgeBaseId"] !== null) {
            $this->KnowledgeBaseId = $param["KnowledgeBaseId"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Categories",$param) and $param["Categories"] !== null) {
            $this->Categories = $param["Categories"];
        }

        if (array_key_exists("ClassIds",$param) and $param["ClassIds"] !== null) {
            $this->ClassIds = $param["ClassIds"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = $param["Tags"];
        }

        if (array_key_exists("Persons",$param) and $param["Persons"] !== null) {
            $this->Persons = $param["Persons"];
        }

        if (array_key_exists("TaskTypes",$param) and $param["TaskTypes"] !== null) {
            $this->TaskTypes = $param["TaskTypes"];
        }
    }
}
