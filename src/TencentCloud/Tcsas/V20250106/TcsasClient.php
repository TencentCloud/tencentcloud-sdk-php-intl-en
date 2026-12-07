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

namespace TencentCloud\Tcsas\V20250106;

use TencentCloud\Common\AbstractClient;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Credential;
use TencentCloud\Tcsas\V20250106\Models as Models;

/**
 * @method Models\AddTeamMemberResponse AddTeamMember(Models\AddTeamMemberRequest $req) This API is used to add a team member.
 * @method Models\ApproveMNPPaymentEnableResponse ApproveMNPPaymentEnable(Models\ApproveMNPPaymentEnableRequest $req) This API is used to allow the superapp to approve the activation of mini program payment.
 * @method Models\ApprovePaymentMerchantBindingResponse ApprovePaymentMerchantBinding(Models\ApprovePaymentMerchantBindingRequest $req) This API is used to allow the superapp to approve the payment merchant binding request of a mini program team.
 * @method Models\ChangePaymentBoundMerchantResponse ChangePaymentBoundMerchant(Models\ChangePaymentBoundMerchantRequest $req) This API is used to change the bound payment merchant.
 * @method Models\ConfigureMNGPreviewResponse ConfigureMNGPreview(Models\ConfigureMNGPreviewRequest $req) This API is used to configure the preview of a mini game.
 * @method Models\ConfigureMNPPreviewResponse ConfigureMNPPreview(Models\ConfigureMNPPreviewRequest $req) This API is used to configure the preview of a mini program.
 * @method Models\CreateApplicationResponse CreateApplication(Models\CreateApplicationRequest $req) This API is used to create a superapp.
 * @method Models\CreateApplicationConfigResponse CreateApplicationConfig(Models\CreateApplicationConfigRequest $req) This API is used to create the configuration for a specified superapp.
 * @method Models\CreateApplicationSensitiveAPIResponse CreateApplicationSensitiveAPI(Models\CreateApplicationSensitiveAPIRequest $req) This API is used to create a superapp sensitive API.
 * @method Models\CreateGlobalDomainACLResponse CreateGlobalDomainACL(Models\CreateGlobalDomainACLRequest $req) This API is used to create a global domain allowlist or blocklist.
 * @method Models\CreateMNGResponse CreateMNG(Models\CreateMNGRequest $req) This API is used to create a mini game.
 * @method Models\CreateMNGAppSecretResponse CreateMNGAppSecret(Models\CreateMNGAppSecretRequest $req) This API is used to create a mini game secret key.
 * @method Models\CreateMNGApprovalResponse CreateMNGApproval(Models\CreateMNGApprovalRequest $req) This API is used to create a mini game approval request.
 * @method Models\CreateMNGDomainACLResponse CreateMNGDomainACL(Models\CreateMNGDomainACLRequest $req) This API is used to create a domain allowlist/blocklist for a mini game.
 * @method Models\CreateMNGSensitiveAPIPermissionApprovalResponse CreateMNGSensitiveAPIPermissionApproval(Models\CreateMNGSensitiveAPIPermissionApprovalRequest $req) This API is used to create a permission request to allow a mini game to call sensitive APIs.
 * @method Models\CreateMNGSubscribeMessageTemplateResponse CreateMNGSubscribeMessageTemplate(Models\CreateMNGSubscribeMessageTemplateRequest $req) This API is used to create a mini game subscription message template.
 * @method Models\CreateMNGVersionResponse CreateMNGVersion(Models\CreateMNGVersionRequest $req) This API is used to create a mini game version.
 * @method Models\CreateMNPResponse CreateMNP(Models\CreateMNPRequest $req) This API is used to create a mini program.
 * @method Models\CreateMNPAppSecretResponse CreateMNPAppSecret(Models\CreateMNPAppSecretRequest $req) This API is used to generate a mini program secret key.
 * @method Models\CreateMNPApprovalResponse CreateMNPApproval(Models\CreateMNPApprovalRequest $req) This API is used to create a mini program approval request.
 * @method Models\CreateMNPDomainACLResponse CreateMNPDomainACL(Models\CreateMNPDomainACLRequest $req) This API is used to create a domain allowlist/blocklist for a mini program.
 * @method Models\CreateMNPSecretKeyResponse CreateMNPSecretKey(Models\CreateMNPSecretKeyRequest $req) This API is used to create a package secret key for a mini program or mini game.
 * @method Models\CreateMNPSensitiveAPIPermissionApprovalResponse CreateMNPSensitiveAPIPermissionApproval(Models\CreateMNPSensitiveAPIPermissionApprovalRequest $req) This API is used to create a permission request to allow a mini program to call sensitive APIs.
 * @method Models\CreateMNPSubscribeMessageTemplateResponse CreateMNPSubscribeMessageTemplate(Models\CreateMNPSubscribeMessageTemplateRequest $req) This API is used to create a mini program subscription message template.
 * @method Models\CreateMNPVersionResponse CreateMNPVersion(Models\CreateMNPVersionRequest $req) This API is used to create a mini program version.
 * @method Models\CreatePresetKeyResponse CreatePresetKey(Models\CreatePresetKeyRequest $req) This API is used to obtain the encryption key.
 * @method Models\CreateTeamResponse CreateTeam(Models\CreateTeamRequest $req) This API is used to create a team.
 * @method Models\CreateUserResponse CreateUser(Models\CreateUserRequest $req) This API is used to create a user.
 * @method Models\DeleteApplicationResponse DeleteApplication(Models\DeleteApplicationRequest $req) This API is used to delete a superapp.
 * @method Models\DeleteApplicationSensitiveAPIResponse DeleteApplicationSensitiveAPI(Models\DeleteApplicationSensitiveAPIRequest $req) This API is used to delete a superapp sensitive API.
 * @method Models\DeleteGlobalDomainResponse DeleteGlobalDomain(Models\DeleteGlobalDomainRequest $req) This API is used to delete domains from the allowlist or blocklist.
 * @method Models\DeleteMNGResponse DeleteMNG(Models\DeleteMNGRequest $req) This API is used to delete a mini game.
 * @method Models\DeleteMNGSubscribeMessageTemplateResponse DeleteMNGSubscribeMessageTemplate(Models\DeleteMNGSubscribeMessageTemplateRequest $req) This API is used to delete a mini game subscription message template.
 * @method Models\DeleteMNPResponse DeleteMNP(Models\DeleteMNPRequest $req) This API is used to delete a mini program.
 * @method Models\DeleteMNPSubscribeMessageTemplateResponse DeleteMNPSubscribeMessageTemplate(Models\DeleteMNPSubscribeMessageTemplateRequest $req) This API is used to delete a mini program subscription message template.
 * @method Models\DeleteTeamResponse DeleteTeam(Models\DeleteTeamRequest $req) This API is used to deletes a team.
 * @method Models\DeleteTeamMemberResponse DeleteTeamMember(Models\DeleteTeamMemberRequest $req) This API is used to delete a team member.
 * @method Models\DeleteUserResponse DeleteUser(Models\DeleteUserRequest $req) This API is used to delete a user.
 * @method Models\DescribeAPPDataDetailLineChartResponse DescribeAPPDataDetailLineChart(Models\DescribeAPPDataDetailLineChartRequest $req) This API is used to query the time-series data for selected superapp metrics.
 * @method Models\DescribeAPPDataOverviewResponse DescribeAPPDataOverview(Models\DescribeAPPDataOverviewRequest $req) This API is used to query the data overview for the selected superapp metrics.
 * @method Models\DescribeAdvertisingLineChartResponse DescribeAdvertisingLineChart(Models\DescribeAdvertisingLineChartRequest $req) This API is used to query the time-series advertising data for a mini program within a specified date range.
 * @method Models\DescribeAdvertisingOverviewResponse DescribeAdvertisingOverview(Models\DescribeAdvertisingOverviewRequest $req) This API is used to query the mini program advertising overview.
 * @method Models\DescribeAppAdvertChartResponse DescribeAppAdvertChart(Models\DescribeAppAdvertChartRequest $req) This API is used to query the time series data of ad metrics for a superapp within a specified date range.
 * @method Models\DescribeAppDeviceRankingResponse DescribeAppDeviceRanking(Models\DescribeAppDeviceRankingRequest $req) This API is used to query the rankings of mini programs and mini games in a superapp by the number of active devices and the number of new devices within a specified time range.
 * @method Models\DescribeAppReportDetailedDataResponse DescribeAppReportDetailedData(Models\DescribeAppReportDetailedDataRequest $req) This API is used to query the daily report data of a superapp within a specified time range.
 * @method Models\DescribeAppReportOverviewDataResponse DescribeAppReportOverviewData(Models\DescribeAppReportOverviewDataRequest $req) This API is used to query overview data for a specified superapp.
 * @method Models\DescribeAppReportOverviewTrendChartResponse DescribeAppReportOverviewTrendChart(Models\DescribeAppReportOverviewTrendChartRequest $req) This API is used to query the time-series data of specified metrics in the superapp overview.
 * @method Models\DescribeAppUsageAnalysisTrendChartResponse DescribeAppUsageAnalysisTrendChart(Models\DescribeAppUsageAnalysisTrendChartRequest $req) This API is used to query the time-series data of a specified usage metric for a superapp within a specified time range.
 * @method Models\DescribeApplicationResponse DescribeApplication(Models\DescribeApplicationRequest $req) This API is used to query the superapp details.
 * @method Models\DescribeApplicationConfigFileResponse DescribeApplicationConfigFile(Models\DescribeApplicationConfigFileRequest $req) This API is used to query the configuration files of a superapp.
 * @method Models\DescribeApplicationConfigInfosResponse DescribeApplicationConfigInfos(Models\DescribeApplicationConfigInfosRequest $req) This API is used to query the superapp configuration information.
 * @method Models\DescribeApplicationListResponse DescribeApplicationList(Models\DescribeApplicationListRequest $req) This API is used to query a list of superapps.
 * @method Models\DescribeApplicationMNPListResponse DescribeApplicationMNPList(Models\DescribeApplicationMNPListRequest $req) This API is used to query the mini program or mini game list associated with a superapp.
 * @method Models\DescribeApplicationSensitiveAPIListResponse DescribeApplicationSensitiveAPIList(Models\DescribeApplicationSensitiveAPIListRequest $req) This API is used to query a list of superapp sensitive APIs.
 * @method Models\DescribeApplicationUsageAnalysisResponse DescribeApplicationUsageAnalysis(Models\DescribeApplicationUsageAnalysisRequest $req) This API is used to query usage analytics for a specified superapp within a specified date range.
 * @method Models\DescribeGlobalDomainACLResponse DescribeGlobalDomainACL(Models\DescribeGlobalDomainACLRequest $req) This API is used to query the global domain allowlist and blocklist.
 * @method Models\DescribeGlobalOverviewDataSummaryResponse DescribeGlobalOverviewDataSummary(Models\DescribeGlobalOverviewDataSummaryRequest $req) This API is used to query the data summary for the global overview.
 * @method Models\DescribeGlobalOverviewReportDetailResponse DescribeGlobalOverviewReportDetail(Models\DescribeGlobalOverviewReportDetailRequest $req) This API is used to query the detailed report data for global overview within a specified date range.
 * @method Models\DescribeMNGResponse DescribeMNG(Models\DescribeMNGRequest $req) This API is used to query the mini game details.
 * @method Models\DescribeMNGAccessAnalysisDetailResponse DescribeMNGAccessAnalysisDetail(Models\DescribeMNGAccessAnalysisDetailRequest $req) This API is used to query the detailed visit analysis data for a mini game within a specified date range.
 * @method Models\DescribeMNGAccessAnalysisLineChartResponse DescribeMNGAccessAnalysisLineChart(Models\DescribeMNGAccessAnalysisLineChartRequest $req) This API is used to query the time-series visit data of a mini game.
 * @method Models\DescribeMNGAccessAnalysisOverviewResponse DescribeMNGAccessAnalysisOverview(Models\DescribeMNGAccessAnalysisOverviewRequest $req) This API is used to query an overview of visit analysis data for a mini game within a specified date range.
 * @method Models\DescribeMNGActiveUserRealTimeStatisticsResponse DescribeMNGActiveUserRealTimeStatistics(Models\DescribeMNGActiveUserRealTimeStatisticsRequest $req) This API is used to query the mini game real-time active user statistics.
 * @method Models\DescribeMNGAdvertisingDetailResponse DescribeMNGAdvertisingDetail(Models\DescribeMNGAdvertisingDetailRequest $req) This API is used to query the detailed mini game advertising data over a specified period.
 * @method Models\DescribeMNGAdvertisingLineChartResponse DescribeMNGAdvertisingLineChart(Models\DescribeMNGAdvertisingLineChartRequest $req) This API is used to query the time-series advertising data of a mini game.
 * @method Models\DescribeMNGAdvertisingOverviewResponse DescribeMNGAdvertisingOverview(Models\DescribeMNGAdvertisingOverviewRequest $req) This API is used to query an overview of mini game ad metrics within a specified date range.
 * @method Models\DescribeMNGAllStageVersionsResponse DescribeMNGAllStageVersions(Models\DescribeMNGAllStageVersionsRequest $req) This API is used to query mini game version information across all phases.
 * @method Models\DescribeMNGAppSecretResponse DescribeMNGAppSecret(Models\DescribeMNGAppSecretRequest $req) This API is used to query mini game secret keys.
 * @method Models\DescribeMNGCategoryResponse DescribeMNGCategory(Models\DescribeMNGCategoryRequest $req) This API is used to query the mini game categories.
 * @method Models\DescribeMNGDomainACLResponse DescribeMNGDomainACL(Models\DescribeMNGDomainACLRequest $req) This API is used to query the domain name allowlist/blocklist of a mini game.
 * @method Models\DescribeMNGListResponse DescribeMNGList(Models\DescribeMNGListRequest $req) This API is used to query the list of mini games.
 * @method Models\DescribeMNGMAUDataDetailResponse DescribeMNGMAUDataDetail(Models\DescribeMNGMAUDataDetailRequest $req) This API is used to query the detailed mini game monthly active user data.
 * @method Models\DescribeMNGMAULineChartResponse DescribeMNGMAULineChart(Models\DescribeMNGMAULineChartRequest $req) This API is used to query the time-series MAU data of a mini game.
 * @method Models\DescribeMNGMAUMonthlyComparisonMetricCardResponse DescribeMNGMAUMonthlyComparisonMetricCard(Models\DescribeMNGMAUMonthlyComparisonMetricCardRequest $req) This API is used to query the MAU comparison data for a mini game between two months.
 * @method Models\DescribeMNGOfflinePackageURLResponse DescribeMNGOfflinePackageURL(Models\DescribeMNGOfflinePackageURLRequest $req) This API is used to query the download URL of the mini game package.
 * @method Models\DescribeMNGPaymentLineChartResponse DescribeMNGPaymentLineChart(Models\DescribeMNGPaymentLineChartRequest $req) This API is used to query the time-series payment data of a mini game.
 * @method Models\DescribeMNGPaymentOverviewResponse DescribeMNGPaymentOverview(Models\DescribeMNGPaymentOverviewRequest $req) This API is used to query an overview of mini game payment data within a specified period.
 * @method Models\DescribeMNGPaymentReportDetailResponse DescribeMNGPaymentReportDetail(Models\DescribeMNGPaymentReportDetailRequest $req) This API is used to query a detailed payment report data for a mini game.
 * @method Models\DescribeMNGPaymentRetentionAnalysisResponse DescribeMNGPaymentRetentionAnalysis(Models\DescribeMNGPaymentRetentionAnalysisRequest $req) This API is used to query the mini game payment retention data.
 * @method Models\DescribeMNGPreviewResponse DescribeMNGPreview(Models\DescribeMNGPreviewRequest $req) This API is used to query the mini game preview details.
 * @method Models\DescribeMNGReleasedVersionHistoryResponse DescribeMNGReleasedVersionHistory(Models\DescribeMNGReleasedVersionHistoryRequest $req) This API is used to query the release version history of a mini game.
 * @method Models\DescribeMNGRetentionDataResponse DescribeMNGRetentionData(Models\DescribeMNGRetentionDataRequest $req) This API is used to query the user retention data for a mini game within a specified date range.
 * @method Models\DescribeMNGSensitiveAPIPermissionApprovalResponse DescribeMNGSensitiveAPIPermissionApproval(Models\DescribeMNGSensitiveAPIPermissionApprovalRequest $req) This API is used to query the details of permission requests to allow a mini game to call sensitive APIs.
 * @method Models\DescribeMNGSensitiveAPIPermissionListResponse DescribeMNGSensitiveAPIPermissionList(Models\DescribeMNGSensitiveAPIPermissionListRequest $req) This API is used to query a list of sensitive APIs that are available to the mini game.
 * @method Models\DescribeMNGSubscribeMessageTemplateResponse DescribeMNGSubscribeMessageTemplate(Models\DescribeMNGSubscribeMessageTemplateRequest $req) This API is used to query mini game subscription message template details.
 * @method Models\DescribeMNGSubscribeMessageTemplateLibraryResponse DescribeMNGSubscribeMessageTemplateLibrary(Models\DescribeMNGSubscribeMessageTemplateLibraryRequest $req) This API is used to query mini game subscription message template library details.
 * @method Models\DescribeMNGSubscribeMessageTemplateLibraryListResponse DescribeMNGSubscribeMessageTemplateLibraryList(Models\DescribeMNGSubscribeMessageTemplateLibraryListRequest $req) This API is used to query the mini game subscription message template library list.
 * @method Models\DescribeMNGSubscribeMessageTemplateListResponse DescribeMNGSubscribeMessageTemplateList(Models\DescribeMNGSubscribeMessageTemplateListRequest $req) This API is used to query the mini game subscription message template list.
 * @method Models\DescribeMNGVersionResponse DescribeMNGVersion(Models\DescribeMNGVersionRequest $req) This API is used to query the mini game version creation results.
 * @method Models\DescribeMNGVersionAuditDetailResponse DescribeMNGVersionAuditDetail(Models\DescribeMNGVersionAuditDetailRequest $req) This API is used to query mini game version approval details.
 * @method Models\DescribeMNGVersionAuditListResponse DescribeMNGVersionAuditList(Models\DescribeMNGVersionAuditListRequest $req) This API is used to query mini game version approval records.
 * @method Models\DescribeMNPResponse DescribeMNP(Models\DescribeMNPRequest $req) This API is used to query the mini program details.
 * @method Models\DescribeMNPAccessAnalysisOverviewResponse DescribeMNPAccessAnalysisOverview(Models\DescribeMNPAccessAnalysisOverviewRequest $req) This API is used to query the overview of mini program visit analysis data within a specified date range.
 * @method Models\DescribeMNPActiveUserRealTimeStatisticsResponse DescribeMNPActiveUserRealTimeStatistics(Models\DescribeMNPActiveUserRealTimeStatisticsRequest $req) This API is used to query the mini program real-time active user statistics.
 * @method Models\DescribeMNPAdvertisingDetailResponse DescribeMNPAdvertisingDetail(Models\DescribeMNPAdvertisingDetailRequest $req) This API is used to query the detailed advertising data for a mini program within a specified date range.
 * @method Models\DescribeMNPAllStageVersionsResponse DescribeMNPAllStageVersions(Models\DescribeMNPAllStageVersionsRequest $req) This API is used to query mini program version information across all phases.
 * @method Models\DescribeMNPAppSecretResponse DescribeMNPAppSecret(Models\DescribeMNPAppSecretRequest $req) This API is used to query mini program secret keys.
 * @method Models\DescribeMNPApprovalListResponse DescribeMNPApprovalList(Models\DescribeMNPApprovalListRequest $req) This API is used to query a list of approval requests related with a mini program.
 * @method Models\DescribeMNPCategoryResponse DescribeMNPCategory(Models\DescribeMNPCategoryRequest $req) This API is used to query the mini program category list.
 * @method Models\DescribeMNPDomainACLResponse DescribeMNPDomainACL(Models\DescribeMNPDomainACLRequest $req) This API is used to query the domain allowlist/blocklist of a mini program.
 * @method Models\DescribeMNPListResponse DescribeMNPList(Models\DescribeMNPListRequest $req) This API is used to query the mini program list.
 * @method Models\DescribeMNPMAUDataDetailResponse DescribeMNPMAUDataDetail(Models\DescribeMNPMAUDataDetailRequest $req) This API is used to query the detailed mini program monthly active user data.
 * @method Models\DescribeMNPMAULineChartResponse DescribeMNPMAULineChart(Models\DescribeMNPMAULineChartRequest $req) This API is used to query the time-series MAU data of a mini program.
 * @method Models\DescribeMNPMAUMetricCardResponse DescribeMNPMAUMetricCard(Models\DescribeMNPMAUMetricCardRequest $req) This API is used to query the MAU comparison data for a mini program between two months.
 * @method Models\DescribeMNPOfflinePackageURLResponse DescribeMNPOfflinePackageURL(Models\DescribeMNPOfflinePackageURLRequest $req) This API is used to query the download URL of the mini program package.
 * @method Models\DescribeMNPPageAnalysisDetailResponse DescribeMNPPageAnalysisDetail(Models\DescribeMNPPageAnalysisDetailRequest $req) This API is used to query the detailed mini program page visit data.
 * @method Models\DescribeMNPPaymentApprovalInfoResponse DescribeMNPPaymentApprovalInfo(Models\DescribeMNPPaymentApprovalInfoRequest $req) This API is used to query the mini program payment approval information.
 * @method Models\DescribeMNPPreviewResponse DescribeMNPPreview(Models\DescribeMNPPreviewRequest $req) This API is used to query the mini program preview details.
 * @method Models\DescribeMNPReleasedVersionHistoryResponse DescribeMNPReleasedVersionHistory(Models\DescribeMNPReleasedVersionHistoryRequest $req) This API is used to query the release version history of a mini program.
 * @method Models\DescribeMNPReportDataLineChartResponse DescribeMNPReportDataLineChart(Models\DescribeMNPReportDataLineChartRequest $req) This API is used to query the time-series visit data of a mini program within a given date range.
 * @method Models\DescribeMNPReportDetailResponse DescribeMNPReportDetail(Models\DescribeMNPReportDetailRequest $req) This API is used to query the detailed mini program visit analysis data.
 * @method Models\DescribeMNPRetentionDataResponse DescribeMNPRetentionData(Models\DescribeMNPRetentionDataRequest $req) This API is used to query the mini program user retention data within a specified date range.
 * @method Models\DescribeMNPSensitiveAPIPermissionApprovalResponse DescribeMNPSensitiveAPIPermissionApproval(Models\DescribeMNPSensitiveAPIPermissionApprovalRequest $req) This API is used to query the details of a sensitive API permission request for a mini program.
 * @method Models\DescribeMNPSensitiveAPIPermissionApprovalListResponse DescribeMNPSensitiveAPIPermissionApprovalList(Models\DescribeMNPSensitiveAPIPermissionApprovalListRequest $req) This API is used to query a list of permission requests to allow a mini program to call sensitive APIs.
 * @method Models\DescribeMNPSensitiveAPIPermissionListResponse DescribeMNPSensitiveAPIPermissionList(Models\DescribeMNPSensitiveAPIPermissionListRequest $req) This API is used to query the list of sensitive APIs that available to a mini program.
 * @method Models\DescribeMNPSubscribeMessageTemplateResponse DescribeMNPSubscribeMessageTemplate(Models\DescribeMNPSubscribeMessageTemplateRequest $req) This API is used to query mini program subscription message template details.
 * @method Models\DescribeMNPSubscribeMessageTemplateLibraryResponse DescribeMNPSubscribeMessageTemplateLibrary(Models\DescribeMNPSubscribeMessageTemplateLibraryRequest $req) This API is used to query mini program subscription message template library details.
 * @method Models\DescribeMNPSubscribeMessageTemplateLibraryListResponse DescribeMNPSubscribeMessageTemplateLibraryList(Models\DescribeMNPSubscribeMessageTemplateLibraryListRequest $req) This API is used to query the mini program subscription message template library list.
 * @method Models\DescribeMNPSubscribeMessageTemplateListResponse DescribeMNPSubscribeMessageTemplateList(Models\DescribeMNPSubscribeMessageTemplateListRequest $req) This API is used to query the mini program subscription message template list.
 * @method Models\DescribeMNPVersionResponse DescribeMNPVersion(Models\DescribeMNPVersionRequest $req) This API is used to query the mini program version creation results.
 * @method Models\DescribeMNPVersionAuditDetailResponse DescribeMNPVersionAuditDetail(Models\DescribeMNPVersionAuditDetailRequest $req) This API is used to query mini program version approval details.
 * @method Models\DescribeMNPVersionAuditListResponse DescribeMNPVersionAuditList(Models\DescribeMNPVersionAuditListRequest $req) This API is used to query mini program version approval records.
 * @method Models\DescribePaymentDataDetailResponse DescribePaymentDataDetail(Models\DescribePaymentDataDetailRequest $req) This API is used to query the mini program payment data details within a specified date range.
 * @method Models\DescribePaymentDataLineChartResponse DescribePaymentDataLineChart(Models\DescribePaymentDataLineChartRequest $req) This API is used to query the time-series payment data of a mini program.
 * @method Models\DescribePaymentDataOverviewResponse DescribePaymentDataOverview(Models\DescribePaymentDataOverviewRequest $req) This API is used to query an overview of mini program payment data within a specified date range.
 * @method Models\DescribeRoleListResponse DescribeRoleList(Models\DescribeRoleListRequest $req) This API is used to query a list of roles.
 * @method Models\DescribeTeamResponse DescribeTeam(Models\DescribeTeamRequest $req) This API is used to query the team details.
 * @method Models\DescribeTeamListResponse DescribeTeamList(Models\DescribeTeamListRequest $req) This API is used to query the teams.
 * @method Models\DescribeTeamMemberListResponse DescribeTeamMemberList(Models\DescribeTeamMemberListRequest $req) This API is used to query a list of team members.
 * @method Models\DescribeTempSecret4UploadFile2CosResponse DescribeTempSecret4UploadFile2Cos(Models\DescribeTempSecret4UploadFile2CosRequest $req) This API is used to obtain a temporary key for file uploads.
 * @method Models\DescribeUserResponse DescribeUser(Models\DescribeUserRequest $req) This API is used to query the user details.
 * @method Models\DescribeUserListResponse DescribeUserList(Models\DescribeUserListRequest $req) This API is used to query a list of users.
 * @method Models\DisableApplicationSensitiveAPIResponse DisableApplicationSensitiveAPI(Models\DisableApplicationSensitiveAPIRequest $req) This API is used to disable a superapp sensitive API.
 * @method Models\DisableMNPPaymentResponse DisableMNPPayment(Models\DisableMNPPaymentRequest $req) This API is used to allow the superapp to actively disable mini program payment.
 * @method Models\EnableApplicationSensitiveAPIResponse EnableApplicationSensitiveAPI(Models\EnableApplicationSensitiveAPIRequest $req) This API is used to enable a superapp sensitive API.
 * @method Models\ModifyApplicationResponse ModifyApplication(Models\ModifyApplicationRequest $req) This API is used to change the superapp information.
 * @method Models\ModifyApplicationConfigResponse ModifyApplicationConfig(Models\ModifyApplicationConfigRequest $req) This API is used to edit the configuration of a superapp.
 * @method Models\ModifyGlobalDomainResponse ModifyGlobalDomain(Models\ModifyGlobalDomainRequest $req) This API is used to modify the domain allowlist or blocklist.
 * @method Models\ModifyMNGResponse ModifyMNG(Models\ModifyMNGRequest $req) This API is used to edit the mini game information.
 * @method Models\ModifyMNGAppSecretStatusResponse ModifyMNGAppSecretStatus(Models\ModifyMNGAppSecretStatusRequest $req) This API is used to modify the secret key status of a mini game.
 * @method Models\ModifyMNGDomainResponse ModifyMNGDomain(Models\ModifyMNGDomainRequest $req) This API is used to edit the mini game domain information.
 * @method Models\ModifyMNPResponse ModifyMNP(Models\ModifyMNPRequest $req) This API is used to edit the mini program information.
 * @method Models\ModifyMNPAppSecretStatusResponse ModifyMNPAppSecretStatus(Models\ModifyMNPAppSecretStatusRequest $req) This API is used to modify the secret key status of a mini program.
 * @method Models\ModifyMNPDomainResponse ModifyMNPDomain(Models\ModifyMNPDomainRequest $req) This API is used to edit the mini program domain information.
 * @method Models\ModifyTeamResponse ModifyTeam(Models\ModifyTeamRequest $req) This API is used to change the team information.
 * @method Models\ModifyTeamMemberResponse ModifyTeamMember(Models\ModifyTeamMemberRequest $req) This API is used to modify the team member information.
 * @method Models\ModifyUserResponse ModifyUser(Models\ModifyUserRequest $req) This API is used to modify the user information.
 * @method Models\ProcessMNPApprovalResponse ProcessMNPApproval(Models\ProcessMNPApprovalRequest $req) This API is used to process mini program approval requests.
 * @method Models\ProcessMNPSensitiveAPIPermissionApprovalResponse ProcessMNPSensitiveAPIPermissionApproval(Models\ProcessMNPSensitiveAPIPermissionApprovalRequest $req) This API is used to process a sensitive API permission request for a mini program.
 * @method Models\QueryMNPMerchantInfoResponse QueryMNPMerchantInfo(Models\QueryMNPMerchantInfoRequest $req) This API is used to query the merchant information of a mini program.
 * @method Models\ReleaseMNGVersionResponse ReleaseMNGVersion(Models\ReleaseMNGVersionRequest $req) This API is used to release a mini game version.
 * @method Models\ReleaseMNPVersionResponse ReleaseMNPVersion(Models\ReleaseMNPVersionRequest $req) This API is used to release a mini program version.
 * @method Models\RemoveMNGResponse RemoveMNG(Models\RemoveMNGRequest $req) This API is used to remove a mini game.
 * @method Models\RemoveMNPResponse RemoveMNP(Models\RemoveMNPRequest $req) This API is used to remove a mini program.
 * @method Models\RequestPaymentEnableResponse RequestPaymentEnable(Models\RequestPaymentEnableRequest $req) This API is used to request the activation of mini program payment.
 * @method Models\RequestPaymentMerchantBindingResponse RequestPaymentMerchantBinding(Models\RequestPaymentMerchantBindingRequest $req) This API is used to request the binding of a payment merchant to a team.
 * @method Models\ResetMNGAppSecretResponse ResetMNGAppSecret(Models\ResetMNGAppSecretRequest $req) This API is used to reset a mini game secret key.
 * @method Models\ResetMNPAppSecretResponse ResetMNPAppSecret(Models\ResetMNPAppSecretRequest $req) This API is used to reset a mini program secret key.
 * @method Models\RollbackMNGVersionResponse RollbackMNGVersion(Models\RollbackMNGVersionRequest $req) This API is used to roll back the released version of a mini game to a specified version.
 * @method Models\RollbackMNPVersionResponse RollbackMNPVersion(Models\RollbackMNPVersionRequest $req) This API is used to roll back the released version of a mini program to a specified version.
 * @method Models\UnbindMNPPaymentMerchantResponse UnbindMNPPaymentMerchant(Models\UnbindMNPPaymentMerchantRequest $req) This API is used to allow a mini program team to actively unbind the payment merchant.
 * @method Models\UnbindPaymentMerchantResponse UnbindPaymentMerchant(Models\UnbindPaymentMerchantRequest $req) This API is used to allow the superapp to actively unbind the payment merchant.
 */

class TcsasClient extends AbstractClient
{
    /**
     * @var string
     */
    protected $endpoint = "tcsas.intl.tencentcloudapi.com";

    /**
     * @var string
     */
    protected $service = "tcsas";

    /**
     * @var string
     */
    protected $version = "2025-01-06";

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
        $respClass = "TencentCloud"."\\".ucfirst("tcsas")."\\"."V20250106\\Models"."\\".ucfirst($action)."Response";
        $obj = new $respClass();
        $obj->deserialize($response);
        return $obj;
    }
}
