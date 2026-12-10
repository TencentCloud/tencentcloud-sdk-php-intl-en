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
 * DeleteFile request structure.
 *
 * @method string getWorkspaceId() Obtain <p>Workspace ID. Source: WorkspaceId returned by the ListWorkspaces API</p>
 * @method void setWorkspaceId(string $WorkspaceId) Set <p>Workspace ID. Source: WorkspaceId returned by the ListWorkspaces API</p>
 * @method string getFileId() Obtain <p>File ID. Source: FileId returned by the CreateFile / ListFiles / GetFile API</p>
 * @method void setFileId(string $FileId) Set <p>File ID. Source: FileId returned by the CreateFile / ListFiles / GetFile API</p>
 * @method string getFileType() Obtain <p>File type. Valid values: FILE (regular file/script), NOTEBOOK_FILE (Notebook), SQL_FILE (SQL file). Corresponds to EntityType in common/domain/entity.proto</p>
 * @method void setFileType(string $FileType) Set <p>File type. Valid values: FILE (regular file/script), NOTEBOOK_FILE (Notebook), SQL_FILE (SQL file). Corresponds to EntityType in common/domain/entity.proto</p>
 */
class DeleteFileRequest extends AbstractModel
{
    /**
     * @var string <p>Workspace ID. Source: WorkspaceId returned by the ListWorkspaces API</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>File ID. Source: FileId returned by the CreateFile / ListFiles / GetFile API</p>
     */
    public $FileId;

    /**
     * @var string <p>File type. Valid values: FILE (regular file/script), NOTEBOOK_FILE (Notebook), SQL_FILE (SQL file). Corresponds to EntityType in common/domain/entity.proto</p>
     */
    public $FileType;

    /**
     * @param string $WorkspaceId <p>Workspace ID. Source: WorkspaceId returned by the ListWorkspaces API</p>
     * @param string $FileId <p>File ID. Source: FileId returned by the CreateFile / ListFiles / GetFile API</p>
     * @param string $FileType <p>File type. Valid values: FILE (regular file/script), NOTEBOOK_FILE (Notebook), SQL_FILE (SQL file). Corresponds to EntityType in common/domain/entity.proto</p>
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
        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("FileId",$param) and $param["FileId"] !== null) {
            $this->FileId = $param["FileId"];
        }

        if (array_key_exists("FileType",$param) and $param["FileType"] !== null) {
            $this->FileType = $param["FileType"];
        }
    }
}
