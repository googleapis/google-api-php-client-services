<?php
/*
 * Copyright 2014 Google Inc.
 *
 * Licensed under the Apache License, Version 2.0 (the "License"); you may not
 * use this file except in compliance with the License. You may obtain a copy of
 * the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS, WITHOUT
 * WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied. See the
 * License for the specific language governing permissions and limitations under
 * the License.
 */

namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaDataConnector extends \Google\Collection
{
  /**
   * Default value.
   */
  public const ACTION_STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  /**
   * The connector is being set up.
   */
  public const ACTION_STATE_CREATING = 'CREATING';
  /**
   * The connector is successfully set up and awaiting next sync run.
   */
  public const ACTION_STATE_ACTIVE = 'ACTIVE';
  /**
   * The connector is in error. The error details can be found in
   * DataConnector.errors. If the error is unfixable, the DataConnector can be
   * deleted by CollectionService.DeleteCollection API.
   */
  public const ACTION_STATE_FAILED = 'FAILED';
  /**
   * The connector is actively syncing records from the data source.
   */
  public const ACTION_STATE_RUNNING = 'RUNNING';
  /**
   * The connector has completed a sync run, but encountered non-fatal errors.
   */
  public const ACTION_STATE_WARNING = 'WARNING';
  /**
   * Connector initialization failed. Potential causes include runtime errors or
   * issues in the asynchronous pipeline, preventing the request from reaching
   * downstream services (except for some connector types).
   */
  public const ACTION_STATE_INITIALIZATION_FAILED = 'INITIALIZATION_FAILED';
  /**
   * Connector is in the process of an update.
   */
  public const ACTION_STATE_UPDATING = 'UPDATING';
  /**
   * Default value.
   */
  public const CONNECTOR_TYPE_CONNECTOR_TYPE_UNSPECIFIED = 'CONNECTOR_TYPE_UNSPECIFIED';
  /**
   * Third party connector to connector to third party application.
   */
  public const CONNECTOR_TYPE_THIRD_PARTY = 'THIRD_PARTY';
  /**
   * Data connector connects between FHIR store and VAIS datastore.
   */
  public const CONNECTOR_TYPE_GCP_FHIR = 'GCP_FHIR';
  /**
   * Big query connector.
   */
  public const CONNECTOR_TYPE_BIG_QUERY = 'BIG_QUERY';
  /**
   * Google Cloud Storage connector.
   */
  public const CONNECTOR_TYPE_GCS = 'GCS';
  /**
   * Gmail connector.
   */
  public const CONNECTOR_TYPE_GOOGLE_MAIL = 'GOOGLE_MAIL';
  /**
   * Google Calendar connector.
   */
  public const CONNECTOR_TYPE_GOOGLE_CALENDAR = 'GOOGLE_CALENDAR';
  /**
   * Google Drive connector.
   */
  public const CONNECTOR_TYPE_GOOGLE_DRIVE = 'GOOGLE_DRIVE';
  /**
   * Native Cloud Identity connector for people search powered by People API.
   */
  public const CONNECTOR_TYPE_NATIVE_CLOUD_IDENTITY = 'NATIVE_CLOUD_IDENTITY';
  /**
   * Federated connector, it is a third party connector that doesn't ingestion
   * data, and search is powered by third party application's API.
   */
  public const CONNECTOR_TYPE_THIRD_PARTY_FEDERATED = 'THIRD_PARTY_FEDERATED';
  /**
   * Connector utilized for End User Authentication features.
   */
  public const CONNECTOR_TYPE_THIRD_PARTY_EUA = 'THIRD_PARTY_EUA';
  /**
   * Google Cloud NetApp Volumes connector.
   */
  public const CONNECTOR_TYPE_GCNV = 'GCNV';
  /**
   * Google Chat connector.
   */
  public const CONNECTOR_TYPE_GOOGLE_CHAT = 'GOOGLE_CHAT';
  /**
   * Google Sites connector.
   */
  public const CONNECTOR_TYPE_GOOGLE_SITES = 'GOOGLE_SITES';
  /**
   * Remote MCP based connector.
   */
  public const CONNECTOR_TYPE_REMOTE_MCP = 'REMOTE_MCP';
  /**
   * Google Workspace connector.
   */
  public const CONNECTOR_TYPE_GOOGLE_WORKSPACE = 'GOOGLE_WORKSPACE';
  /**
   * Default value.
   */
  public const REALTIME_STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  /**
   * The connector is being set up.
   */
  public const REALTIME_STATE_CREATING = 'CREATING';
  /**
   * The connector is successfully set up and awaiting next sync run.
   */
  public const REALTIME_STATE_ACTIVE = 'ACTIVE';
  /**
   * The connector is in error. The error details can be found in
   * DataConnector.errors. If the error is unfixable, the DataConnector can be
   * deleted by CollectionService.DeleteCollection API.
   */
  public const REALTIME_STATE_FAILED = 'FAILED';
  /**
   * The connector is actively syncing records from the data source.
   */
  public const REALTIME_STATE_RUNNING = 'RUNNING';
  /**
   * The connector has completed a sync run, but encountered non-fatal errors.
   */
  public const REALTIME_STATE_WARNING = 'WARNING';
  /**
   * Connector initialization failed. Potential causes include runtime errors or
   * issues in the asynchronous pipeline, preventing the request from reaching
   * downstream services (except for some connector types).
   */
  public const REALTIME_STATE_INITIALIZATION_FAILED = 'INITIALIZATION_FAILED';
  /**
   * Connector is in the process of an update.
   */
  public const REALTIME_STATE_UPDATING = 'UPDATING';
  /**
   * Default value.
   */
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  /**
   * The connector is being set up.
   */
  public const STATE_CREATING = 'CREATING';
  /**
   * The connector is successfully set up and awaiting next sync run.
   */
  public const STATE_ACTIVE = 'ACTIVE';
  /**
   * The connector is in error. The error details can be found in
   * DataConnector.errors. If the error is unfixable, the DataConnector can be
   * deleted by CollectionService.DeleteCollection API.
   */
  public const STATE_FAILED = 'FAILED';
  /**
   * The connector is actively syncing records from the data source.
   */
  public const STATE_RUNNING = 'RUNNING';
  /**
   * The connector has completed a sync run, but encountered non-fatal errors.
   */
  public const STATE_WARNING = 'WARNING';
  /**
   * Connector initialization failed. Potential causes include runtime errors or
   * issues in the asynchronous pipeline, preventing the request from reaching
   * downstream services (except for some connector types).
   */
  public const STATE_INITIALIZATION_FAILED = 'INITIALIZATION_FAILED';
  /**
   * Connector is in the process of an update.
   */
  public const STATE_UPDATING = 'UPDATING';
  /**
   * The connector will sync data periodically based on the refresh_interval.
   * Use it with auto_run_disabled to pause the periodic sync, or indicate a
   * one-time sync.
   */
  public const SYNC_MODE_PERIODIC = 'PERIODIC';
  /**
   * The data will be synced in real time.
   */
  public const SYNC_MODE_STREAMING = 'STREAMING';
  /**
   * Connector that doesn't ingest data will have this value
   */
  public const SYNC_MODE_UNSPECIFIED = 'UNSPECIFIED';
  protected $collection_key = 'staticIpAddresses';
  /**
   * Optional. Whether the connector will be created with an ACL config.
   * Currently this field only affects Cloud Storage and BigQuery connectors.
   *
   * @var bool
   */
  public $aclEnabled;
  protected $actionConfigType = GoogleCloudDiscoveryengineV1alphaActionConfig::class;
  protected $actionConfigDataType = '';
  /**
   * Output only. State of the action connector. This reflects whether the
   * action connector is initializing, active or has encountered errors.
   *
   * @var string
   */
  public $actionState;
  protected $alertPolicyConfigsType = GoogleCloudDiscoveryengineV1alphaAlertPolicyConfig::class;
  protected $alertPolicyConfigsDataType = 'array';
  /**
   * Optional. Existing Agent Identity `AuthProvider` resource name bound to
   * this connector's MCP server instead of a Gemini Enterprise-managed
   * provider. Supported only when `data_source` is `"custom_mcp"`. The
   * `AuthProvider` must be in the same project and location as the
   * `DataConnector` and in the `ENABLED` state. Its lifecycle is owned by the
   * caller; Discovery Engine never mutates or deletes it. Format:
   * `projects/{project}/locations/{location}/authProviders/{auth_provider}`
   *
   * @var string
   */
  public $authProvider;
  /**
   * Optional. Indicates whether the connector is disabled for auto run. It can
   * be used to pause periodical and real time sync. Update: with the
   * introduction of incremental_sync_disabled, auto_run_disabled is used to
   * pause/disable only full syncs
   *
   * @var bool
   */
  public $autoRunDisabled;
  protected $bapConfigType = GoogleCloudDiscoveryengineV1alphaBAPConfig::class;
  protected $bapConfigDataType = '';
  /**
   * Output only. User actions that must be completed before the connector can
   * start syncing data.
   *
   * @var string[]
   */
  public $blockingReasons;
  protected $cliConfigType = GoogleCloudDiscoveryengineV1alphaCliConfig::class;
  protected $cliConfigDataType = '';
  /**
   * Optional. The modes enabled for this connector. Default state is
   * CONNECTOR_MODE_UNSPECIFIED.
   *
   * @var string[]
   */
  public $connectorModes;
  /**
   * Optional. If set, this value instead of `data_source` is used to fetch the
   * corresponding connector source.
   *
   * @var string
   */
  public $connectorSourceId;
  protected $connectorToolsType = GoogleCloudDiscoveryengineV1alphaConnectorTool::class;
  protected $connectorToolsDataType = 'array';
  /**
   * Output only. The type of connector. Each source can only map to one type.
   * For example, salesforce, confluence and jira have THIRD_PARTY connector
   * type. It is not mutable once set by system.
   *
   * @var string
   */
  public $connectorType;
  /**
   * Optional. Whether the END USER AUTHENTICATION connector is created in SaaS.
   *
   * @var bool
   */
  public $createEuaSaas;
  /**
   * Output only. Timestamp the DataConnector was created at.
   *
   * @var string
   */
  public $createTime;
  protected $dataProtectionPolicyType = GoogleCloudDiscoveryengineV1alphaDataProtectionPolicy::class;
  protected $dataProtectionPolicyDataType = '';
  /**
   * Required. The identifier for the data source. For the full, up-to-date list
   * of supported connectors and their values, see [Connect a third-party data s
   * ource](https://docs.cloud.google.com/gemini/enterprise/docs/connectors/conn
   * ect-third-party-data-source#sources-by-launch-stage).
   *
   * @var string
   */
  public $dataSource;
  protected $destinationConfigsType = GoogleCloudDiscoveryengineV1alphaDestinationConfig::class;
  protected $destinationConfigsDataType = 'array';
  protected $dynamicToolsType = GoogleCloudDiscoveryengineV1alphaDynamicTool::class;
  protected $dynamicToolsDataType = 'array';
  /**
   * Output only. The list of FQDNs of the data connector can egress to. This
   * includes both FQDN derived from the customer provided instance URL and
   * default per connector type FQDNs.
   *
   * @var string[]
   */
  public $egressFqdns;
  protected $endUserConfigType = GoogleCloudDiscoveryengineV1alphaDataConnectorEndUserConfig::class;
  protected $endUserConfigDataType = '';
  protected $entitiesType = GoogleCloudDiscoveryengineV1alphaDataConnectorSourceEntity::class;
  protected $entitiesDataType = 'array';
  protected $errorsType = GoogleRpcStatus::class;
  protected $errorsDataType = 'array';
  protected $federatedConfigType = GoogleCloudDiscoveryengineV1alphaDataConnectorFederatedConfig::class;
  protected $federatedConfigDataType = '';
  /**
   * Optional. If the connector is a hybrid connector, determines whether
   * ingestion is enabled and appropriate resources are provisioned during
   * connector creation. If the connector is not a hybrid connector, this field
   * is ignored.
   *
   * @var bool
   */
  public $hybridIngestionDisabled;
  /**
   * The refresh interval to sync the Access Control List information for the
   * documents ingested by this connector. If not set, the access control list
   * will be refreshed at the default interval of 30 minutes. The identity
   * refresh interval can be at least 30 minutes and at most 7 days.
   *
   * @deprecated
   * @var string
   */
  public $identityRefreshInterval;
  protected $identityScheduleConfigType = GoogleCloudDiscoveryengineV1alphaIdentityScheduleConfig::class;
  protected $identityScheduleConfigDataType = '';
  /**
   * Optional. The refresh interval specifically for incremental data syncs. If
   * unset, incremental syncs will use the default from env, set to 3hrs. The
   * minimum is 30 minutes and maximum is 7 days. Applicable to only 3P
   * connectors. When the refresh interval is set to the same value as the
   * incremental refresh interval, incremental sync will be disabled.
   *
   * @var string
   */
  public $incrementalRefreshInterval;
  /**
   * Optional. Indicates whether incremental syncs are paused for this
   * connector. This is independent of auto_run_disabled. Applicable to only 3P
   * connectors. When the refresh interval is set to the same value as the
   * incremental refresh interval, incremental sync will be disabled, i.e. set
   * to true.
   *
   * @var bool
   */
  public $incrementalSyncDisabled;
  /**
   * Required data connector parameters in json string format.
   *
   * @var string
   */
  public $jsonParams;
  /**
   * Input only. The KMS key to be used to protect the DataStores managed by
   * this connector. Must be set for requests that need to comply with CMEK Org
   * Policy protections. If this field is set and processed successfully, the
   * DataStores created by this connector will be protected by the KMS key.
   *
   * @var string
   */
  public $kmsKeyName;
  /**
   * Output only. For periodic connectors only, the last time a data sync was
   * completed.
   *
   * @var string
   */
  public $lastSyncTime;
  /**
   * Output only. The most recent timestamp when this DataConnector was paused,
   * affecting all functionalities such as data synchronization. Pausing a
   * connector has the following effects: - All functionalities, including data
   * synchronization, are halted. - Any ongoing data synchronization job will be
   * canceled. - No future data synchronization runs will be scheduled nor can
   * be triggered.
   *
   * @var string
   */
  public $latestPauseTime;
  protected $metadataType = GoogleCloudDiscoveryengineV1alphaDataConnectorConnectorMetadata::class;
  protected $metadataDataType = '';
  /**
   * Identifier. The full resource name of the Data Connector. Format:
   * `projects/locations/collections/dataConnector`.
   *
   * @var string
   */
  public $name;
  protected $nextSyncTimeType = GoogleTypeDateTime::class;
  protected $nextSyncTimeDataType = '';
  /**
   * Output only. The static IP addresses used by this connector for OAuth APIs
   * (e.g. end user authentication). These are surfaced separately from
   * `static_ip_addresses` so that customers can apply granular firewall
   * settings for OAuth endpoints. Only populated for connectors that have
   * static IP enabled and are used for actions and/or federated search.
   *
   * @var string[]
   */
  public $oauthStaticIpAddresses;
  /**
   * Required data connector parameters in structured json format.
   *
   * @var array[]
   */
  public $params;
  /**
   * Output only. The tenant project ID associated with private connectivity
   * connectors. This project must be allowlisted by in order for the connector
   * to function.
   *
   * @var string
   */
  public $privateConnectivityProjectId;
  /**
   * Output only. real-time sync state
   *
   * @var string
   */
  public $realtimeState;
  protected $realtimeSyncConfigType = GoogleCloudDiscoveryengineV1alphaDataConnectorRealtimeSyncConfig::class;
  protected $realtimeSyncConfigDataType = '';
  /**
   * Required. The refresh interval for data sync. If duration is set to 0, the
   * data will be synced in real time. The streaming feature is not supported
   * yet. The minimum is 30 minutes and maximum is 7 days. When the refresh
   * interval is set to the same value as the incremental refresh interval,
   * incremental sync will be disabled.
   *
   * @var string
   */
  public $refreshInterval;
  /**
   * Optional. Specifies keys to be removed from the 'params' field. This is
   * only active when 'params' is included in the 'update_mask' in an
   * UpdateDataConnectorRequest. Deletion takes precedence if a key is both in
   * 'remove_param_keys' and present in the 'params' field of the request.
   *
   * @var string[]
   */
  public $removeParamKeys;
  /**
   * Output only. State of the connector.
   *
   * @var string
   */
  public $state;
  /**
   * Output only. The static IP addresses used by this connector.
   *
   * @var string[]
   */
  public $staticIpAddresses;
  /**
   * Optional. Whether customer has enabled static IP addresses for this
   * connector.
   *
   * @var bool
   */
  public $staticIpEnabled;
  /**
   * The data synchronization mode supported by the data connector.
   *
   * @var string
   */
  public $syncMode;
  /**
   * Optional. Immutable. User-facing, version-independent label for this
   * connector. May be shared by multiple connectors under the same (project,
   * location, collection, data_source); tag-based lookup returns the one with
   * the greatest create_time. Optional at Create time. If the caller omits
   * `tag`, the server auto-derives one from the collection_id (falling back to
   * data_source, else a time-based `t-` sentinel). The auto-derived tag is
   * subject to the same immutability guarantee as a caller-supplied one, so
   * callers who care about the exact tag value should provide it explicitly
   * rather than relying on the server default. Agent Designer resolves
   * connectors via (data_source, tag) when set, falling back to the legacy
   * resource-name lookup when unset, so connectors created before the tag-write
   * launch continue to work without a backfill.
   *
   * @var string
   */
  public $tag;
  /**
   * Output only. Timestamp the DataConnector was last updated.
   *
   * @var string
   */
  public $updateTime;
  /**
   * Output only. Whether the connector is created with VPC-SC enabled.
   *
   * @var bool
   */
  public $vpcscEnabled;

  /**
   * Optional. Whether the connector will be created with an ACL config.
   * Currently this field only affects Cloud Storage and BigQuery connectors.
   *
   * @param bool $aclEnabled
   */
  public function setAclEnabled($aclEnabled)
  {
    $this->aclEnabled = $aclEnabled;
  }
  /**
   * @return bool
   */
  public function getAclEnabled()
  {
    return $this->aclEnabled;
  }
  /**
   * Optional. Action configurations to make the connector support actions.
   *
   * @param GoogleCloudDiscoveryengineV1alphaActionConfig $actionConfig
   */
  public function setActionConfig(GoogleCloudDiscoveryengineV1alphaActionConfig $actionConfig)
  {
    $this->actionConfig = $actionConfig;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaActionConfig
   */
  public function getActionConfig()
  {
    return $this->actionConfig;
  }
  /**
   * Output only. State of the action connector. This reflects whether the
   * action connector is initializing, active or has encountered errors.
   *
   * Accepted values: STATE_UNSPECIFIED, CREATING, ACTIVE, FAILED, RUNNING,
   * WARNING, INITIALIZATION_FAILED, UPDATING
   *
   * @param self::ACTION_STATE_* $actionState
   */
  public function setActionState($actionState)
  {
    $this->actionState = $actionState;
  }
  /**
   * @return self::ACTION_STATE_*
   */
  public function getActionState()
  {
    return $this->actionState;
  }
  /**
   * Optional. The connector level alert config.
   *
   * @param GoogleCloudDiscoveryengineV1alphaAlertPolicyConfig[] $alertPolicyConfigs
   */
  public function setAlertPolicyConfigs($alertPolicyConfigs)
  {
    $this->alertPolicyConfigs = $alertPolicyConfigs;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaAlertPolicyConfig[]
   */
  public function getAlertPolicyConfigs()
  {
    return $this->alertPolicyConfigs;
  }
  /**
   * Optional. Existing Agent Identity `AuthProvider` resource name bound to
   * this connector's MCP server instead of a Gemini Enterprise-managed
   * provider. Supported only when `data_source` is `"custom_mcp"`. The
   * `AuthProvider` must be in the same project and location as the
   * `DataConnector` and in the `ENABLED` state. Its lifecycle is owned by the
   * caller; Discovery Engine never mutates or deletes it. Format:
   * `projects/{project}/locations/{location}/authProviders/{auth_provider}`
   *
   * @param string $authProvider
   */
  public function setAuthProvider($authProvider)
  {
    $this->authProvider = $authProvider;
  }
  /**
   * @return string
   */
  public function getAuthProvider()
  {
    return $this->authProvider;
  }
  /**
   * Optional. Indicates whether the connector is disabled for auto run. It can
   * be used to pause periodical and real time sync. Update: with the
   * introduction of incremental_sync_disabled, auto_run_disabled is used to
   * pause/disable only full syncs
   *
   * @param bool $autoRunDisabled
   */
  public function setAutoRunDisabled($autoRunDisabled)
  {
    $this->autoRunDisabled = $autoRunDisabled;
  }
  /**
   * @return bool
   */
  public function getAutoRunDisabled()
  {
    return $this->autoRunDisabled;
  }
  /**
   * Optional. The configuration for establishing a BAP connection.
   *
   * @param GoogleCloudDiscoveryengineV1alphaBAPConfig $bapConfig
   */
  public function setBapConfig(GoogleCloudDiscoveryengineV1alphaBAPConfig $bapConfig)
  {
    $this->bapConfig = $bapConfig;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaBAPConfig
   */
  public function getBapConfig()
  {
    return $this->bapConfig;
  }
  /**
   * Output only. User actions that must be completed before the connector can
   * start syncing data.
   *
   * @param string[] $blockingReasons
   */
  public function setBlockingReasons($blockingReasons)
  {
    $this->blockingReasons = $blockingReasons;
  }
  /**
   * @return string[]
   */
  public function getBlockingReasons()
  {
    return $this->blockingReasons;
  }
  /**
   * Optional. The configuration for establishing a CLI connection.
   *
   * @param GoogleCloudDiscoveryengineV1alphaCliConfig $cliConfig
   */
  public function setCliConfig(GoogleCloudDiscoveryengineV1alphaCliConfig $cliConfig)
  {
    $this->cliConfig = $cliConfig;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaCliConfig
   */
  public function getCliConfig()
  {
    return $this->cliConfig;
  }
  /**
   * Optional. The modes enabled for this connector. Default state is
   * CONNECTOR_MODE_UNSPECIFIED.
   *
   * @param string[] $connectorModes
   */
  public function setConnectorModes($connectorModes)
  {
    $this->connectorModes = $connectorModes;
  }
  /**
   * @return string[]
   */
  public function getConnectorModes()
  {
    return $this->connectorModes;
  }
  /**
   * Optional. If set, this value instead of `data_source` is used to fetch the
   * corresponding connector source.
   *
   * @param string $connectorSourceId
   */
  public function setConnectorSourceId($connectorSourceId)
  {
    $this->connectorSourceId = $connectorSourceId;
  }
  /**
   * @return string
   */
  public function getConnectorSourceId()
  {
    return $this->connectorSourceId;
  }
  /**
   * Optional. The connector's tools, each with whether it is available, whether
   * agents may call it, and its HITL mode. Built when the connector is read;
   * only the admin's choices are stored. On update, each listed tool's
   * `enabled` and `hitl_mode` replace the admin's choice; only an available
   * tool can change.
   *
   * @param GoogleCloudDiscoveryengineV1alphaConnectorTool[] $connectorTools
   */
  public function setConnectorTools($connectorTools)
  {
    $this->connectorTools = $connectorTools;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaConnectorTool[]
   */
  public function getConnectorTools()
  {
    return $this->connectorTools;
  }
  /**
   * Output only. The type of connector. Each source can only map to one type.
   * For example, salesforce, confluence and jira have THIRD_PARTY connector
   * type. It is not mutable once set by system.
   *
   * Accepted values: CONNECTOR_TYPE_UNSPECIFIED, THIRD_PARTY, GCP_FHIR,
   * BIG_QUERY, GCS, GOOGLE_MAIL, GOOGLE_CALENDAR, GOOGLE_DRIVE,
   * NATIVE_CLOUD_IDENTITY, THIRD_PARTY_FEDERATED, THIRD_PARTY_EUA, GCNV,
   * GOOGLE_CHAT, GOOGLE_SITES, REMOTE_MCP, GOOGLE_WORKSPACE
   *
   * @param self::CONNECTOR_TYPE_* $connectorType
   */
  public function setConnectorType($connectorType)
  {
    $this->connectorType = $connectorType;
  }
  /**
   * @return self::CONNECTOR_TYPE_*
   */
  public function getConnectorType()
  {
    return $this->connectorType;
  }
  /**
   * Optional. Whether the END USER AUTHENTICATION connector is created in SaaS.
   *
   * @param bool $createEuaSaas
   */
  public function setCreateEuaSaas($createEuaSaas)
  {
    $this->createEuaSaas = $createEuaSaas;
  }
  /**
   * @return bool
   */
  public function getCreateEuaSaas()
  {
    return $this->createEuaSaas;
  }
  /**
   * Output only. Timestamp the DataConnector was created at.
   *
   * @param string $createTime
   */
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  /**
   * @return string
   */
  public function getCreateTime()
  {
    return $this->createTime;
  }
  /**
   * Optional. Specifies the data protection policy for the connector.
   *
   * @param GoogleCloudDiscoveryengineV1alphaDataProtectionPolicy $dataProtectionPolicy
   */
  public function setDataProtectionPolicy(GoogleCloudDiscoveryengineV1alphaDataProtectionPolicy $dataProtectionPolicy)
  {
    $this->dataProtectionPolicy = $dataProtectionPolicy;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaDataProtectionPolicy
   */
  public function getDataProtectionPolicy()
  {
    return $this->dataProtectionPolicy;
  }
  /**
   * Required. The identifier for the data source. For the full, up-to-date list
   * of supported connectors and their values, see [Connect a third-party data s
   * ource](https://docs.cloud.google.com/gemini/enterprise/docs/connectors/conn
   * ect-third-party-data-source#sources-by-launch-stage).
   *
   * @param string $dataSource
   */
  public function setDataSource($dataSource)
  {
    $this->dataSource = $dataSource;
  }
  /**
   * @return string
   */
  public function getDataSource()
  {
    return $this->dataSource;
  }
  /**
   * Optional. Any target destinations used to connect to third-party services.
   *
   * @param GoogleCloudDiscoveryengineV1alphaDestinationConfig[] $destinationConfigs
   */
  public function setDestinationConfigs($destinationConfigs)
  {
    $this->destinationConfigs = $destinationConfigs;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaDestinationConfig[]
   */
  public function getDestinationConfigs()
  {
    return $this->destinationConfigs;
  }
  /**
   * Output only. The dynamic tools fetched for this connector.
   *
   * @param GoogleCloudDiscoveryengineV1alphaDynamicTool[] $dynamicTools
   */
  public function setDynamicTools($dynamicTools)
  {
    $this->dynamicTools = $dynamicTools;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaDynamicTool[]
   */
  public function getDynamicTools()
  {
    return $this->dynamicTools;
  }
  /**
   * Output only. The list of FQDNs of the data connector can egress to. This
   * includes both FQDN derived from the customer provided instance URL and
   * default per connector type FQDNs.
   *
   * @param string[] $egressFqdns
   */
  public function setEgressFqdns($egressFqdns)
  {
    $this->egressFqdns = $egressFqdns;
  }
  /**
   * @return string[]
   */
  public function getEgressFqdns()
  {
    return $this->egressFqdns;
  }
  /**
   * Optional. Any params and credentials used specifically for EUA connectors.
   *
   * @param GoogleCloudDiscoveryengineV1alphaDataConnectorEndUserConfig $endUserConfig
   */
  public function setEndUserConfig(GoogleCloudDiscoveryengineV1alphaDataConnectorEndUserConfig $endUserConfig)
  {
    $this->endUserConfig = $endUserConfig;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaDataConnectorEndUserConfig
   */
  public function getEndUserConfig()
  {
    return $this->endUserConfig;
  }
  /**
   * List of entities from the connected data source to ingest.
   *
   * @param GoogleCloudDiscoveryengineV1alphaDataConnectorSourceEntity[] $entities
   */
  public function setEntities($entities)
  {
    $this->entities = $entities;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaDataConnectorSourceEntity[]
   */
  public function getEntities()
  {
    return $this->entities;
  }
  /**
   * Output only. The errors from initialization or from the latest connector
   * run.
   *
   * @param GoogleRpcStatus[] $errors
   */
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  /**
   * @return GoogleRpcStatus[]
   */
  public function getErrors()
  {
    return $this->errors;
  }
  /**
   * Optional. Any params and credentials used specifically for hybrid
   * connectors supporting FEDERATED mode. This field should only be set if the
   * connector is a hybrid connector and we want to enable FEDERATED mode.
   *
   * @param GoogleCloudDiscoveryengineV1alphaDataConnectorFederatedConfig $federatedConfig
   */
  public function setFederatedConfig(GoogleCloudDiscoveryengineV1alphaDataConnectorFederatedConfig $federatedConfig)
  {
    $this->federatedConfig = $federatedConfig;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaDataConnectorFederatedConfig
   */
  public function getFederatedConfig()
  {
    return $this->federatedConfig;
  }
  /**
   * Optional. If the connector is a hybrid connector, determines whether
   * ingestion is enabled and appropriate resources are provisioned during
   * connector creation. If the connector is not a hybrid connector, this field
   * is ignored.
   *
   * @param bool $hybridIngestionDisabled
   */
  public function setHybridIngestionDisabled($hybridIngestionDisabled)
  {
    $this->hybridIngestionDisabled = $hybridIngestionDisabled;
  }
  /**
   * @return bool
   */
  public function getHybridIngestionDisabled()
  {
    return $this->hybridIngestionDisabled;
  }
  /**
   * The refresh interval to sync the Access Control List information for the
   * documents ingested by this connector. If not set, the access control list
   * will be refreshed at the default interval of 30 minutes. The identity
   * refresh interval can be at least 30 minutes and at most 7 days.
   *
   * @deprecated
   * @param string $identityRefreshInterval
   */
  public function setIdentityRefreshInterval($identityRefreshInterval)
  {
    $this->identityRefreshInterval = $identityRefreshInterval;
  }
  /**
   * @deprecated
   * @return string
   */
  public function getIdentityRefreshInterval()
  {
    return $this->identityRefreshInterval;
  }
  /**
   * The configuration for the identity data synchronization runs. This contains
   * the refresh interval to sync the Access Control List information for the
   * documents ingested by this connector.
   *
   * @param GoogleCloudDiscoveryengineV1alphaIdentityScheduleConfig $identityScheduleConfig
   */
  public function setIdentityScheduleConfig(GoogleCloudDiscoveryengineV1alphaIdentityScheduleConfig $identityScheduleConfig)
  {
    $this->identityScheduleConfig = $identityScheduleConfig;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaIdentityScheduleConfig
   */
  public function getIdentityScheduleConfig()
  {
    return $this->identityScheduleConfig;
  }
  /**
   * Optional. The refresh interval specifically for incremental data syncs. If
   * unset, incremental syncs will use the default from env, set to 3hrs. The
   * minimum is 30 minutes and maximum is 7 days. Applicable to only 3P
   * connectors. When the refresh interval is set to the same value as the
   * incremental refresh interval, incremental sync will be disabled.
   *
   * @param string $incrementalRefreshInterval
   */
  public function setIncrementalRefreshInterval($incrementalRefreshInterval)
  {
    $this->incrementalRefreshInterval = $incrementalRefreshInterval;
  }
  /**
   * @return string
   */
  public function getIncrementalRefreshInterval()
  {
    return $this->incrementalRefreshInterval;
  }
  /**
   * Optional. Indicates whether incremental syncs are paused for this
   * connector. This is independent of auto_run_disabled. Applicable to only 3P
   * connectors. When the refresh interval is set to the same value as the
   * incremental refresh interval, incremental sync will be disabled, i.e. set
   * to true.
   *
   * @param bool $incrementalSyncDisabled
   */
  public function setIncrementalSyncDisabled($incrementalSyncDisabled)
  {
    $this->incrementalSyncDisabled = $incrementalSyncDisabled;
  }
  /**
   * @return bool
   */
  public function getIncrementalSyncDisabled()
  {
    return $this->incrementalSyncDisabled;
  }
  /**
   * Required data connector parameters in json string format.
   *
   * @param string $jsonParams
   */
  public function setJsonParams($jsonParams)
  {
    $this->jsonParams = $jsonParams;
  }
  /**
   * @return string
   */
  public function getJsonParams()
  {
    return $this->jsonParams;
  }
  /**
   * Input only. The KMS key to be used to protect the DataStores managed by
   * this connector. Must be set for requests that need to comply with CMEK Org
   * Policy protections. If this field is set and processed successfully, the
   * DataStores created by this connector will be protected by the KMS key.
   *
   * @param string $kmsKeyName
   */
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  /**
   * @return string
   */
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  /**
   * Output only. For periodic connectors only, the last time a data sync was
   * completed.
   *
   * @param string $lastSyncTime
   */
  public function setLastSyncTime($lastSyncTime)
  {
    $this->lastSyncTime = $lastSyncTime;
  }
  /**
   * @return string
   */
  public function getLastSyncTime()
  {
    return $this->lastSyncTime;
  }
  /**
   * Output only. The most recent timestamp when this DataConnector was paused,
   * affecting all functionalities such as data synchronization. Pausing a
   * connector has the following effects: - All functionalities, including data
   * synchronization, are halted. - Any ongoing data synchronization job will be
   * canceled. - No future data synchronization runs will be scheduled nor can
   * be triggered.
   *
   * @param string $latestPauseTime
   */
  public function setLatestPauseTime($latestPauseTime)
  {
    $this->latestPauseTime = $latestPauseTime;
  }
  /**
   * @return string
   */
  public function getLatestPauseTime()
  {
    return $this->latestPauseTime;
  }
  /**
   * Optional. User-facing metadata for the connector. Populated from the
   * connector's generated metadata / registry `ConnectorSource`.
   *
   * @param GoogleCloudDiscoveryengineV1alphaDataConnectorConnectorMetadata $metadata
   */
  public function setMetadata(GoogleCloudDiscoveryengineV1alphaDataConnectorConnectorMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaDataConnectorConnectorMetadata
   */
  public function getMetadata()
  {
    return $this->metadata;
  }
  /**
   * Identifier. The full resource name of the Data Connector. Format:
   * `projects/locations/collections/dataConnector`.
   *
   * @param string $name
   */
  public function setName($name)
  {
    $this->name = $name;
  }
  /**
   * @return string
   */
  public function getName()
  {
    return $this->name;
  }
  /**
   * Defines the scheduled time for the next data synchronization. This field
   * requires hour , minute, and time_zone from the [IANA Time Zone
   * Database](https://www.iana.org/time-zones). This is utilized when the data
   * connector has a refresh interval greater than 1 day. When the hours or
   * minutes are not specified, we will assume a sync time of 0:00. The user
   * must provide a time zone to avoid ambiguity.
   *
   * @param GoogleTypeDateTime $nextSyncTime
   */
  public function setNextSyncTime(GoogleTypeDateTime $nextSyncTime)
  {
    $this->nextSyncTime = $nextSyncTime;
  }
  /**
   * @return GoogleTypeDateTime
   */
  public function getNextSyncTime()
  {
    return $this->nextSyncTime;
  }
  /**
   * Output only. The static IP addresses used by this connector for OAuth APIs
   * (e.g. end user authentication). These are surfaced separately from
   * `static_ip_addresses` so that customers can apply granular firewall
   * settings for OAuth endpoints. Only populated for connectors that have
   * static IP enabled and are used for actions and/or federated search.
   *
   * @param string[] $oauthStaticIpAddresses
   */
  public function setOauthStaticIpAddresses($oauthStaticIpAddresses)
  {
    $this->oauthStaticIpAddresses = $oauthStaticIpAddresses;
  }
  /**
   * @return string[]
   */
  public function getOauthStaticIpAddresses()
  {
    return $this->oauthStaticIpAddresses;
  }
  /**
   * Required data connector parameters in structured json format.
   *
   * @param array[] $params
   */
  public function setParams($params)
  {
    $this->params = $params;
  }
  /**
   * @return array[]
   */
  public function getParams()
  {
    return $this->params;
  }
  /**
   * Output only. The tenant project ID associated with private connectivity
   * connectors. This project must be allowlisted by in order for the connector
   * to function.
   *
   * @param string $privateConnectivityProjectId
   */
  public function setPrivateConnectivityProjectId($privateConnectivityProjectId)
  {
    $this->privateConnectivityProjectId = $privateConnectivityProjectId;
  }
  /**
   * @return string
   */
  public function getPrivateConnectivityProjectId()
  {
    return $this->privateConnectivityProjectId;
  }
  /**
   * Output only. real-time sync state
   *
   * Accepted values: STATE_UNSPECIFIED, CREATING, ACTIVE, FAILED, RUNNING,
   * WARNING, INITIALIZATION_FAILED, UPDATING
   *
   * @param self::REALTIME_STATE_* $realtimeState
   */
  public function setRealtimeState($realtimeState)
  {
    $this->realtimeState = $realtimeState;
  }
  /**
   * @return self::REALTIME_STATE_*
   */
  public function getRealtimeState()
  {
    return $this->realtimeState;
  }
  /**
   * Optional. The configuration for realtime sync.
   *
   * @param GoogleCloudDiscoveryengineV1alphaDataConnectorRealtimeSyncConfig $realtimeSyncConfig
   */
  public function setRealtimeSyncConfig(GoogleCloudDiscoveryengineV1alphaDataConnectorRealtimeSyncConfig $realtimeSyncConfig)
  {
    $this->realtimeSyncConfig = $realtimeSyncConfig;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaDataConnectorRealtimeSyncConfig
   */
  public function getRealtimeSyncConfig()
  {
    return $this->realtimeSyncConfig;
  }
  /**
   * Required. The refresh interval for data sync. If duration is set to 0, the
   * data will be synced in real time. The streaming feature is not supported
   * yet. The minimum is 30 minutes and maximum is 7 days. When the refresh
   * interval is set to the same value as the incremental refresh interval,
   * incremental sync will be disabled.
   *
   * @param string $refreshInterval
   */
  public function setRefreshInterval($refreshInterval)
  {
    $this->refreshInterval = $refreshInterval;
  }
  /**
   * @return string
   */
  public function getRefreshInterval()
  {
    return $this->refreshInterval;
  }
  /**
   * Optional. Specifies keys to be removed from the 'params' field. This is
   * only active when 'params' is included in the 'update_mask' in an
   * UpdateDataConnectorRequest. Deletion takes precedence if a key is both in
   * 'remove_param_keys' and present in the 'params' field of the request.
   *
   * @param string[] $removeParamKeys
   */
  public function setRemoveParamKeys($removeParamKeys)
  {
    $this->removeParamKeys = $removeParamKeys;
  }
  /**
   * @return string[]
   */
  public function getRemoveParamKeys()
  {
    return $this->removeParamKeys;
  }
  /**
   * Output only. State of the connector.
   *
   * Accepted values: STATE_UNSPECIFIED, CREATING, ACTIVE, FAILED, RUNNING,
   * WARNING, INITIALIZATION_FAILED, UPDATING
   *
   * @param self::STATE_* $state
   */
  public function setState($state)
  {
    $this->state = $state;
  }
  /**
   * @return self::STATE_*
   */
  public function getState()
  {
    return $this->state;
  }
  /**
   * Output only. The static IP addresses used by this connector.
   *
   * @param string[] $staticIpAddresses
   */
  public function setStaticIpAddresses($staticIpAddresses)
  {
    $this->staticIpAddresses = $staticIpAddresses;
  }
  /**
   * @return string[]
   */
  public function getStaticIpAddresses()
  {
    return $this->staticIpAddresses;
  }
  /**
   * Optional. Whether customer has enabled static IP addresses for this
   * connector.
   *
   * @param bool $staticIpEnabled
   */
  public function setStaticIpEnabled($staticIpEnabled)
  {
    $this->staticIpEnabled = $staticIpEnabled;
  }
  /**
   * @return bool
   */
  public function getStaticIpEnabled()
  {
    return $this->staticIpEnabled;
  }
  /**
   * The data synchronization mode supported by the data connector.
   *
   * Accepted values: PERIODIC, STREAMING, UNSPECIFIED
   *
   * @param self::SYNC_MODE_* $syncMode
   */
  public function setSyncMode($syncMode)
  {
    $this->syncMode = $syncMode;
  }
  /**
   * @return self::SYNC_MODE_*
   */
  public function getSyncMode()
  {
    return $this->syncMode;
  }
  /**
   * Optional. Immutable. User-facing, version-independent label for this
   * connector. May be shared by multiple connectors under the same (project,
   * location, collection, data_source); tag-based lookup returns the one with
   * the greatest create_time. Optional at Create time. If the caller omits
   * `tag`, the server auto-derives one from the collection_id (falling back to
   * data_source, else a time-based `t-` sentinel). The auto-derived tag is
   * subject to the same immutability guarantee as a caller-supplied one, so
   * callers who care about the exact tag value should provide it explicitly
   * rather than relying on the server default. Agent Designer resolves
   * connectors via (data_source, tag) when set, falling back to the legacy
   * resource-name lookup when unset, so connectors created before the tag-write
   * launch continue to work without a backfill.
   *
   * @param string $tag
   */
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  /**
   * @return string
   */
  public function getTag()
  {
    return $this->tag;
  }
  /**
   * Output only. Timestamp the DataConnector was last updated.
   *
   * @param string $updateTime
   */
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  /**
   * @return string
   */
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  /**
   * Output only. Whether the connector is created with VPC-SC enabled.
   *
   * @param bool $vpcscEnabled
   */
  public function setVpcscEnabled($vpcscEnabled)
  {
    $this->vpcscEnabled = $vpcscEnabled;
  }
  /**
   * @return bool
   */
  public function getVpcscEnabled()
  {
    return $this->vpcscEnabled;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDiscoveryengineV1alphaDataConnector::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaDataConnector');
