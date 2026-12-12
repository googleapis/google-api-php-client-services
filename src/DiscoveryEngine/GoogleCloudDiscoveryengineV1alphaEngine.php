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

class GoogleCloudDiscoveryengineV1alphaEngine extends \Google\Collection
{
  /**
   * All non specified apps.
   */
  public const APP_TYPE_APP_TYPE_UNSPECIFIED = 'APP_TYPE_UNSPECIFIED';
  /**
   * App type for intranet search and Agentspace.
   */
  public const APP_TYPE_APP_TYPE_INTRANET = 'APP_TYPE_INTRANET';
  /**
   * Default value. For Spark and non-Spark non-configurable billing approach.
   * General pricing model.
   */
  public const CONFIGURABLE_BILLING_APPROACH_CONFIGURABLE_BILLING_APPROACH_UNSPECIFIED = 'CONFIGURABLE_BILLING_APPROACH_UNSPECIFIED';
  /**
   * The billing approach follows configurations specified by customer.
   */
  public const CONFIGURABLE_BILLING_APPROACH_CONFIGURABLE_BILLING_APPROACH_ENABLED = 'CONFIGURABLE_BILLING_APPROACH_ENABLED';
  /**
   * Unspecified feature toggle state. Treated as `GENERAL`.
   */
  public const GLOBAL_FEATURE_TOGGLE_STATE_GLOBAL_FEATURE_TOGGLE_STATE_UNSPECIFIED = 'GLOBAL_FEATURE_TOGGLE_STATE_UNSPECIFIED';
  /**
   * Gets features and models 4 weeks post GA. Features will be ON at the 4
   * weeks mark post GA.
   */
  public const GLOBAL_FEATURE_TOGGLE_STATE_DELAYED = 'DELAYED';
  /**
   * Gets features and models 2 weeks post GA. Features will be ON at the 2
   * weeks mark post GA.
   */
  public const GLOBAL_FEATURE_TOGGLE_STATE_SCHEDULED = 'SCHEDULED';
  /**
   * Gets features and models at GA. Features will be ON at GA.
   */
  public const GLOBAL_FEATURE_TOGGLE_STATE_GENERAL = 'GENERAL';
  /**
   * Gets features and models at EAP (if in EAP). Features will only be ON if
   * the project is allowlisted.
   */
  public const GLOBAL_FEATURE_TOGGLE_STATE_EARLY = 'EARLY';
  /**
   * Value used when unset.
   */
  public const INDUSTRY_VERTICAL_INDUSTRY_VERTICAL_UNSPECIFIED = 'INDUSTRY_VERTICAL_UNSPECIFIED';
  /**
   * The generic vertical for documents that are not specific to any industry
   * vertical.
   */
  public const INDUSTRY_VERTICAL_GENERIC = 'GENERIC';
  /**
   * The media industry vertical.
   */
  public const INDUSTRY_VERTICAL_MEDIA = 'MEDIA';
  /**
   * The healthcare FHIR vertical.
   */
  public const INDUSTRY_VERTICAL_HEALTHCARE_FHIR = 'HEALTHCARE_FHIR';
  /**
   * Defaults to `MARKETPLACE_AGENT_VISIBILITY_UNSPECIFIED`.
   */
  public const MARKETPLACE_AGENT_VISIBILITY_MARKETPLACE_AGENT_VISIBILITY_UNSPECIFIED = 'MARKETPLACE_AGENT_VISIBILITY_UNSPECIFIED';
  /**
   * Only agents that are currently available for use by the user are visible.
   */
  public const MARKETPLACE_AGENT_VISIBILITY_SHOW_AVAILABLE_AGENTS_ONLY = 'SHOW_AVAILABLE_AGENTS_ONLY';
  /**
   * Show marketplace agents that the user does not yet have access to but are
   * integrated into the engine. This level also includes all agents visible
   * with `SHOW_AVAILABLE_AGENTS_ONLY`.
   */
  public const MARKETPLACE_AGENT_VISIBILITY_SHOW_AGENTS_ALREADY_INTEGRATED = 'SHOW_AGENTS_ALREADY_INTEGRATED';
  /**
   * Show all agents visible with `SHOW_AGENTS_ALREADY_INTEGRATED`, plus agents
   * that have already been purchased by the project/organization, even if they
   * are not currently integrated into the engine.
   */
  public const MARKETPLACE_AGENT_VISIBILITY_SHOW_AGENTS_ALREADY_PURCHASED = 'SHOW_AGENTS_ALREADY_PURCHASED';
  /**
   * All agents in the marketplace are visible, regardless of access or purchase
   * status. This level encompasses all agents shown in the previous levels.
   */
  public const MARKETPLACE_AGENT_VISIBILITY_SHOW_ALL_AGENTS = 'SHOW_ALL_AGENTS';
  /**
   * Default value.
   */
  public const SOLUTION_TYPE_SOLUTION_TYPE_UNSPECIFIED = 'SOLUTION_TYPE_UNSPECIFIED';
  /**
   * Used for Recommendations AI.
   */
  public const SOLUTION_TYPE_SOLUTION_TYPE_RECOMMENDATION = 'SOLUTION_TYPE_RECOMMENDATION';
  /**
   * Used for Discovery Search.
   */
  public const SOLUTION_TYPE_SOLUTION_TYPE_SEARCH = 'SOLUTION_TYPE_SEARCH';
  /**
   * Used for use cases related to the Generative AI agent.
   */
  public const SOLUTION_TYPE_SOLUTION_TYPE_CHAT = 'SOLUTION_TYPE_CHAT';
  /**
   * Used for use cases related to the Generative Chat agent. It's used for
   * Generative chat engine only, the associated data stores must enrolled with
   * `SOLUTION_TYPE_CHAT` solution.
   */
  public const SOLUTION_TYPE_SOLUTION_TYPE_GENERATIVE_CHAT = 'SOLUTION_TYPE_GENERATIVE_CHAT';
  /**
   * Used for AI Mode.
   */
  public const SOLUTION_TYPE_SOLUTION_TYPE_AI_MODE = 'SOLUTION_TYPE_AI_MODE';
  protected $collection_key = 'procurementContactEmails';
  protected $agentGatewaySettingType = GoogleCloudDiscoveryengineV1alphaAgentGatewaySetting::class;
  protected $agentGatewaySettingDataType = '';
  /**
   * Optional. Immutable. This the application type which this engine resource
   * represents. NOTE: this is a new concept independ of existing industry
   * vertical or solution type.
   *
   * @var string
   */
  public $appType;
  /**
   * Output only. The Agent registry containing the agents, MCP servers and
   * tools associated with this engine. Derived server-side from the linked
   * Agent Gateway's registry.
   *
   * @var string
   */
  public $associatedAgentRegistry;
  protected $chatEngineConfigType = GoogleCloudDiscoveryengineV1alphaEngineChatEngineConfig::class;
  protected $chatEngineConfigDataType = '';
  protected $chatEngineMetadataType = GoogleCloudDiscoveryengineV1alphaEngineChatEngineMetadata::class;
  protected $chatEngineMetadataDataType = '';
  protected $cmekConfigType = GoogleCloudDiscoveryengineV1alphaCmekConfig::class;
  protected $cmekConfigDataType = '';
  protected $commonConfigType = GoogleCloudDiscoveryengineV1alphaEngineCommonConfig::class;
  protected $commonConfigDataType = '';
  /**
   * Optional. Configuration for configurable billing approach.
   *
   * @var string
   */
  public $configurableBillingApproach;
  /**
   * Optional. Maps a connector ID (e.g., "hybrid-github", "shopify") to tenant-
   * specific information required for that connector. The structure of the
   * tenant information string is connector-dependent.
   *
   * @var string[]
   */
  public $connectorTenantInfo;
  /**
   * Output only. Timestamp the Recommendation Engine was created at.
   *
   * @var string
   */
  public $createTime;
  /**
   * Optional. The data stores associated with this engine. For
   * SOLUTION_TYPE_SEARCH and SOLUTION_TYPE_RECOMMENDATION type of engines, they
   * can only associate with at most one data store. If solution_type is
   * SOLUTION_TYPE_CHAT, multiple DataStores in the same Collection can be
   * associated here. Note that when used in CreateEngineRequest, one DataStore
   * id must be provided as the system will use it for necessary
   * initializations.
   *
   * @var string[]
   */
  public $dataStoreIds;
  /**
   * Optional. Fully qualified resource names of associated data stores. Data
   * stores may be in different collections, but must be in the same project and
   * location as the engine. Supported for SOLUTION_TYPE_SEARCH,
   * SOLUTION_TYPE_AI_MODE, and SOLUTION_TYPE_GENERATIVE_CHAT engines.
   * SOLUTION_TYPE_CHAT and SOLUTION_TYPE_RECOMMENDATION do not support
   * `data_stores`; use data_store_ids instead. Format: `projects/{project_numbe
   * r}/locations/{location}/collections/{collection}/dataStores/{data_store}` A
   * numeric `{project_number}` and the full collection-qualified resource name
   * are required; project IDs and collection-less `DataStore` names are
   * rejected. Note this field is a superset of data_store_ids. If both
   * `data_stores` and `data_store_ids` are set, they are merged and
   * deduplicated, and data stores in `default_collection` are also returned in
   * `data_store_ids`.
   *
   * @var string[]
   */
  public $dataStores;
  /**
   * Output only. Whether the project is allowed to set
   * `global_feature_toggle_state` to `DELAYED`.
   *
   * @var bool
   */
  public $delayedGlobalFeatureToggleStateAllowed;
  /**
   * Optional. Whether to disable analytics for searches performed on this
   * engine.
   *
   * @var bool
   */
  public $disableAnalytics;
  /**
   * Required. The display name of the engine. Should be human readable. UTF-8
   * encoded string with limit of 1024 characters.
   *
   * @var string
   */
  public $displayName;
  /**
   * Output only. The complete, server-resolved state of every known feature
   * toggle. Unlike `features`, which stores only explicit admin overrides, this
   * map always contains an entry for every toggle. Clients should read toggle
   * state from this field.
   *
   * @var string[]
   */
  public $effectiveFeatures;
  protected $featurePoliciesType = GoogleCloudDiscoveryengineV1alphaEngineFeaturePolicy::class;
  protected $featurePoliciesDataType = 'map';
  /**
   * Optional. Feature config for the engine to opt in or opt out of features.
   * Supported keys: * `*`: all features, if it's present, all other feature
   * state settings are ignored. * `agent-gallery` * `no-code-agent-builder` *
   * `prompt-gallery` * `model-selector` * `notebook-lm` * `people-search` *
   * `people-search-org-chart` * `bi-directional-audio` * `speech-to-text` *
   * `feedback` * `session-sharing` * `personalization-memory` *
   * `personalization-memory-inferred` * `personalization-memory-user-defined` *
   * `personalization-suggested-highlights` * `mobile-app-access` * `disable-
   * agent-sharing` * `disable-image-generation` * `disable-video-generation` *
   * `music-generation` * `speech-generation` * `disable-onedrive-upload` *
   * `disable-talk-to-content` * `disable-google-drive-upload` * `disable-
   * welcome-emails` * `disable-canvas` * `canvas-workspace` * `canvas-app-
   * builder` * `skills` * `skill-sharing` * `skill-sharing-without-admin-
   * approval` * `skill-security-scan` * `skill-upload` * `disable-projects` *
   * `sobi` * `enable-end-user-sharing-with-groups` * `single-agent-
   * orchestration` * `multi-agent-orchestration` * `cross-product-intelligence`
   * * `workflow-agents` * `in-app-notifications` * `code-extraction` * `remote-
   * vm` * `license-tier-badge` * `canvas-app-sharing` * `agent-marketplace` *
   * `agent-scheduling` * `preview-agents` * `plugins` * `mcp-apps`
   *
   * @var string[]
   */
  public $features;
  /**
   * Optional. Controls the global feature toggle state for the engine.
   *
   * @var string
   */
  public $globalFeatureToggleState;
  /**
   * Optional. The industry vertical that the engine registers. The restriction
   * of the Engine industry vertical is based on DataStore: Vertical on Engine
   * has to match vertical of the DataStore linked to the engine.
   *
   * @var string
   */
  public $industryVertical;
  protected $knowledgeGraphConfigType = GoogleCloudDiscoveryengineV1alphaEngineKnowledgeGraphConfig::class;
  protected $knowledgeGraphConfigDataType = '';
  /**
   * Optional. The visibility of marketplace agents in the agent gallery.
   *
   * @var string
   */
  public $marketplaceAgentVisibility;
  protected $mediaRecommendationEngineConfigType = GoogleCloudDiscoveryengineV1alphaEngineMediaRecommendationEngineConfig::class;
  protected $mediaRecommendationEngineConfigDataType = '';
  /**
   * Optional. Maps a model name to its specific configuration for this engine.
   * This allows admin users to turn on/off individual models. This only stores
   * models whose states are overridden by the admin. When the state is
   * unspecified, or model_configs is empty for this model, the system will
   * decide if this model should be available or not based on the default
   * configuration. For example, a preview model should be disabled by default
   * if the admin has not chosen to enable it.
   *
   * @var string[]
   */
  public $modelConfigs;
  /**
   * Immutable. Identifier. The fully qualified resource name of the engine.
   * This field must be a UTF-8 encoded string with a length limit of 1024
   * characters. Format: `projects/{project}/locations/{location}/collections/{c
   * ollection}/engines/{engine}` engine should be 1-63 characters, and valid
   * characters are /a-z0-9. Otherwise, an INVALID_ARGUMENT error is returned.
   *
   * @var string
   */
  public $name;
  protected $observabilityConfigType = GoogleCloudDiscoveryengineV1alphaObservabilityConfig::class;
  protected $observabilityConfigDataType = '';
  /**
   * Optional. The emails of the procurement contacts.
   *
   * @var string[]
   */
  public $procurementContactEmails;
  protected $recommendationMetadataType = GoogleCloudDiscoveryengineV1alphaEngineRecommendationMetadata::class;
  protected $recommendationMetadataDataType = '';
  protected $searchEngineConfigType = GoogleCloudDiscoveryengineV1alphaEngineSearchEngineConfig::class;
  protected $searchEngineConfigDataType = '';
  protected $sessionConfigType = GoogleCloudDiscoveryengineV1alphaSessionConfig::class;
  protected $sessionConfigDataType = '';
  protected $similarDocumentsConfigType = GoogleCloudDiscoveryengineV1alphaEngineSimilarDocumentsEngineConfig::class;
  protected $similarDocumentsConfigDataType = '';
  /**
   * Required. The solutions of the engine.
   *
   * @var string
   */
  public $solutionType;
  /**
   * Output only. Timestamp the Recommendation Engine was last updated.
   *
   * @var string
   */
  public $updateTime;

  /**
   * Optional. The agent gateway setting for the engine.
   *
   * @param GoogleCloudDiscoveryengineV1alphaAgentGatewaySetting $agentGatewaySetting
   */
  public function setAgentGatewaySetting(GoogleCloudDiscoveryengineV1alphaAgentGatewaySetting $agentGatewaySetting)
  {
    $this->agentGatewaySetting = $agentGatewaySetting;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaAgentGatewaySetting
   */
  public function getAgentGatewaySetting()
  {
    return $this->agentGatewaySetting;
  }
  /**
   * Optional. Immutable. This the application type which this engine resource
   * represents. NOTE: this is a new concept independ of existing industry
   * vertical or solution type.
   *
   * Accepted values: APP_TYPE_UNSPECIFIED, APP_TYPE_INTRANET
   *
   * @param self::APP_TYPE_* $appType
   */
  public function setAppType($appType)
  {
    $this->appType = $appType;
  }
  /**
   * @return self::APP_TYPE_*
   */
  public function getAppType()
  {
    return $this->appType;
  }
  /**
   * Output only. The Agent registry containing the agents, MCP servers and
   * tools associated with this engine. Derived server-side from the linked
   * Agent Gateway's registry.
   *
   * @param string $associatedAgentRegistry
   */
  public function setAssociatedAgentRegistry($associatedAgentRegistry)
  {
    $this->associatedAgentRegistry = $associatedAgentRegistry;
  }
  /**
   * @return string
   */
  public function getAssociatedAgentRegistry()
  {
    return $this->associatedAgentRegistry;
  }
  /**
   * Configurations for the Chat Engine. Only applicable if solution_type is
   * SOLUTION_TYPE_CHAT.
   *
   * @param GoogleCloudDiscoveryengineV1alphaEngineChatEngineConfig $chatEngineConfig
   */
  public function setChatEngineConfig(GoogleCloudDiscoveryengineV1alphaEngineChatEngineConfig $chatEngineConfig)
  {
    $this->chatEngineConfig = $chatEngineConfig;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaEngineChatEngineConfig
   */
  public function getChatEngineConfig()
  {
    return $this->chatEngineConfig;
  }
  /**
   * Output only. Additional information of the Chat Engine. Only applicable if
   * solution_type is SOLUTION_TYPE_CHAT.
   *
   * @param GoogleCloudDiscoveryengineV1alphaEngineChatEngineMetadata $chatEngineMetadata
   */
  public function setChatEngineMetadata(GoogleCloudDiscoveryengineV1alphaEngineChatEngineMetadata $chatEngineMetadata)
  {
    $this->chatEngineMetadata = $chatEngineMetadata;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaEngineChatEngineMetadata
   */
  public function getChatEngineMetadata()
  {
    return $this->chatEngineMetadata;
  }
  /**
   * Output only. CMEK-related information for the Engine.
   *
   * @param GoogleCloudDiscoveryengineV1alphaCmekConfig $cmekConfig
   */
  public function setCmekConfig(GoogleCloudDiscoveryengineV1alphaCmekConfig $cmekConfig)
  {
    $this->cmekConfig = $cmekConfig;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaCmekConfig
   */
  public function getCmekConfig()
  {
    return $this->cmekConfig;
  }
  /**
   * Common config spec that specifies the metadata of the engine.
   *
   * @param GoogleCloudDiscoveryengineV1alphaEngineCommonConfig $commonConfig
   */
  public function setCommonConfig(GoogleCloudDiscoveryengineV1alphaEngineCommonConfig $commonConfig)
  {
    $this->commonConfig = $commonConfig;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaEngineCommonConfig
   */
  public function getCommonConfig()
  {
    return $this->commonConfig;
  }
  /**
   * Optional. Configuration for configurable billing approach.
   *
   * Accepted values: CONFIGURABLE_BILLING_APPROACH_UNSPECIFIED,
   * CONFIGURABLE_BILLING_APPROACH_ENABLED
   *
   * @param self::CONFIGURABLE_BILLING_APPROACH_* $configurableBillingApproach
   */
  public function setConfigurableBillingApproach($configurableBillingApproach)
  {
    $this->configurableBillingApproach = $configurableBillingApproach;
  }
  /**
   * @return self::CONFIGURABLE_BILLING_APPROACH_*
   */
  public function getConfigurableBillingApproach()
  {
    return $this->configurableBillingApproach;
  }
  /**
   * Optional. Maps a connector ID (e.g., "hybrid-github", "shopify") to tenant-
   * specific information required for that connector. The structure of the
   * tenant information string is connector-dependent.
   *
   * @param string[] $connectorTenantInfo
   */
  public function setConnectorTenantInfo($connectorTenantInfo)
  {
    $this->connectorTenantInfo = $connectorTenantInfo;
  }
  /**
   * @return string[]
   */
  public function getConnectorTenantInfo()
  {
    return $this->connectorTenantInfo;
  }
  /**
   * Output only. Timestamp the Recommendation Engine was created at.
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
   * Optional. The data stores associated with this engine. For
   * SOLUTION_TYPE_SEARCH and SOLUTION_TYPE_RECOMMENDATION type of engines, they
   * can only associate with at most one data store. If solution_type is
   * SOLUTION_TYPE_CHAT, multiple DataStores in the same Collection can be
   * associated here. Note that when used in CreateEngineRequest, one DataStore
   * id must be provided as the system will use it for necessary
   * initializations.
   *
   * @param string[] $dataStoreIds
   */
  public function setDataStoreIds($dataStoreIds)
  {
    $this->dataStoreIds = $dataStoreIds;
  }
  /**
   * @return string[]
   */
  public function getDataStoreIds()
  {
    return $this->dataStoreIds;
  }
  /**
   * Optional. Fully qualified resource names of associated data stores. Data
   * stores may be in different collections, but must be in the same project and
   * location as the engine. Supported for SOLUTION_TYPE_SEARCH,
   * SOLUTION_TYPE_AI_MODE, and SOLUTION_TYPE_GENERATIVE_CHAT engines.
   * SOLUTION_TYPE_CHAT and SOLUTION_TYPE_RECOMMENDATION do not support
   * `data_stores`; use data_store_ids instead. Format: `projects/{project_numbe
   * r}/locations/{location}/collections/{collection}/dataStores/{data_store}` A
   * numeric `{project_number}` and the full collection-qualified resource name
   * are required; project IDs and collection-less `DataStore` names are
   * rejected. Note this field is a superset of data_store_ids. If both
   * `data_stores` and `data_store_ids` are set, they are merged and
   * deduplicated, and data stores in `default_collection` are also returned in
   * `data_store_ids`.
   *
   * @param string[] $dataStores
   */
  public function setDataStores($dataStores)
  {
    $this->dataStores = $dataStores;
  }
  /**
   * @return string[]
   */
  public function getDataStores()
  {
    return $this->dataStores;
  }
  /**
   * Output only. Whether the project is allowed to set
   * `global_feature_toggle_state` to `DELAYED`.
   *
   * @param bool $delayedGlobalFeatureToggleStateAllowed
   */
  public function setDelayedGlobalFeatureToggleStateAllowed($delayedGlobalFeatureToggleStateAllowed)
  {
    $this->delayedGlobalFeatureToggleStateAllowed = $delayedGlobalFeatureToggleStateAllowed;
  }
  /**
   * @return bool
   */
  public function getDelayedGlobalFeatureToggleStateAllowed()
  {
    return $this->delayedGlobalFeatureToggleStateAllowed;
  }
  /**
   * Optional. Whether to disable analytics for searches performed on this
   * engine.
   *
   * @param bool $disableAnalytics
   */
  public function setDisableAnalytics($disableAnalytics)
  {
    $this->disableAnalytics = $disableAnalytics;
  }
  /**
   * @return bool
   */
  public function getDisableAnalytics()
  {
    return $this->disableAnalytics;
  }
  /**
   * Required. The display name of the engine. Should be human readable. UTF-8
   * encoded string with limit of 1024 characters.
   *
   * @param string $displayName
   */
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  /**
   * @return string
   */
  public function getDisplayName()
  {
    return $this->displayName;
  }
  /**
   * Output only. The complete, server-resolved state of every known feature
   * toggle. Unlike `features`, which stores only explicit admin overrides, this
   * map always contains an entry for every toggle. Clients should read toggle
   * state from this field.
   *
   * @param string[] $effectiveFeatures
   */
  public function setEffectiveFeatures($effectiveFeatures)
  {
    $this->effectiveFeatures = $effectiveFeatures;
  }
  /**
   * @return string[]
   */
  public function getEffectiveFeatures()
  {
    return $this->effectiveFeatures;
  }
  /**
   * Optional. Per-feature access policies, keyed by feature toggle name (see
   * `features`). A feature with no entry is available to every user when it is
   * on. Only features that support access policies are accepted.
   *
   * @param GoogleCloudDiscoveryengineV1alphaEngineFeaturePolicy[] $featurePolicies
   */
  public function setFeaturePolicies($featurePolicies)
  {
    $this->featurePolicies = $featurePolicies;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaEngineFeaturePolicy[]
   */
  public function getFeaturePolicies()
  {
    return $this->featurePolicies;
  }
  /**
   * Optional. Feature config for the engine to opt in or opt out of features.
   * Supported keys: * `*`: all features, if it's present, all other feature
   * state settings are ignored. * `agent-gallery` * `no-code-agent-builder` *
   * `prompt-gallery` * `model-selector` * `notebook-lm` * `people-search` *
   * `people-search-org-chart` * `bi-directional-audio` * `speech-to-text` *
   * `feedback` * `session-sharing` * `personalization-memory` *
   * `personalization-memory-inferred` * `personalization-memory-user-defined` *
   * `personalization-suggested-highlights` * `mobile-app-access` * `disable-
   * agent-sharing` * `disable-image-generation` * `disable-video-generation` *
   * `music-generation` * `speech-generation` * `disable-onedrive-upload` *
   * `disable-talk-to-content` * `disable-google-drive-upload` * `disable-
   * welcome-emails` * `disable-canvas` * `canvas-workspace` * `canvas-app-
   * builder` * `skills` * `skill-sharing` * `skill-sharing-without-admin-
   * approval` * `skill-security-scan` * `skill-upload` * `disable-projects` *
   * `sobi` * `enable-end-user-sharing-with-groups` * `single-agent-
   * orchestration` * `multi-agent-orchestration` * `cross-product-intelligence`
   * * `workflow-agents` * `in-app-notifications` * `code-extraction` * `remote-
   * vm` * `license-tier-badge` * `canvas-app-sharing` * `agent-marketplace` *
   * `agent-scheduling` * `preview-agents` * `plugins` * `mcp-apps`
   *
   * @param string[] $features
   */
  public function setFeatures($features)
  {
    $this->features = $features;
  }
  /**
   * @return string[]
   */
  public function getFeatures()
  {
    return $this->features;
  }
  /**
   * Optional. Controls the global feature toggle state for the engine.
   *
   * Accepted values: GLOBAL_FEATURE_TOGGLE_STATE_UNSPECIFIED, DELAYED,
   * SCHEDULED, GENERAL, EARLY
   *
   * @param self::GLOBAL_FEATURE_TOGGLE_STATE_* $globalFeatureToggleState
   */
  public function setGlobalFeatureToggleState($globalFeatureToggleState)
  {
    $this->globalFeatureToggleState = $globalFeatureToggleState;
  }
  /**
   * @return self::GLOBAL_FEATURE_TOGGLE_STATE_*
   */
  public function getGlobalFeatureToggleState()
  {
    return $this->globalFeatureToggleState;
  }
  /**
   * Optional. The industry vertical that the engine registers. The restriction
   * of the Engine industry vertical is based on DataStore: Vertical on Engine
   * has to match vertical of the DataStore linked to the engine.
   *
   * Accepted values: INDUSTRY_VERTICAL_UNSPECIFIED, GENERIC, MEDIA,
   * HEALTHCARE_FHIR
   *
   * @param self::INDUSTRY_VERTICAL_* $industryVertical
   */
  public function setIndustryVertical($industryVertical)
  {
    $this->industryVertical = $industryVertical;
  }
  /**
   * @return self::INDUSTRY_VERTICAL_*
   */
  public function getIndustryVertical()
  {
    return $this->industryVertical;
  }
  /**
   * Optional. Configurations for the Knowledge Graph. Only applicable if
   * solution_type is SOLUTION_TYPE_SEARCH.
   *
   * @param GoogleCloudDiscoveryengineV1alphaEngineKnowledgeGraphConfig $knowledgeGraphConfig
   */
  public function setKnowledgeGraphConfig(GoogleCloudDiscoveryengineV1alphaEngineKnowledgeGraphConfig $knowledgeGraphConfig)
  {
    $this->knowledgeGraphConfig = $knowledgeGraphConfig;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaEngineKnowledgeGraphConfig
   */
  public function getKnowledgeGraphConfig()
  {
    return $this->knowledgeGraphConfig;
  }
  /**
   * Optional. The visibility of marketplace agents in the agent gallery.
   *
   * Accepted values: MARKETPLACE_AGENT_VISIBILITY_UNSPECIFIED,
   * SHOW_AVAILABLE_AGENTS_ONLY, SHOW_AGENTS_ALREADY_INTEGRATED,
   * SHOW_AGENTS_ALREADY_PURCHASED, SHOW_ALL_AGENTS
   *
   * @param self::MARKETPLACE_AGENT_VISIBILITY_* $marketplaceAgentVisibility
   */
  public function setMarketplaceAgentVisibility($marketplaceAgentVisibility)
  {
    $this->marketplaceAgentVisibility = $marketplaceAgentVisibility;
  }
  /**
   * @return self::MARKETPLACE_AGENT_VISIBILITY_*
   */
  public function getMarketplaceAgentVisibility()
  {
    return $this->marketplaceAgentVisibility;
  }
  /**
   * Configurations for the Media Engine. Only applicable on the data stores
   * with solution_type SOLUTION_TYPE_RECOMMENDATION and IndustryVertical.MEDIA
   * vertical.
   *
   * @param GoogleCloudDiscoveryengineV1alphaEngineMediaRecommendationEngineConfig $mediaRecommendationEngineConfig
   */
  public function setMediaRecommendationEngineConfig(GoogleCloudDiscoveryengineV1alphaEngineMediaRecommendationEngineConfig $mediaRecommendationEngineConfig)
  {
    $this->mediaRecommendationEngineConfig = $mediaRecommendationEngineConfig;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaEngineMediaRecommendationEngineConfig
   */
  public function getMediaRecommendationEngineConfig()
  {
    return $this->mediaRecommendationEngineConfig;
  }
  /**
   * Optional. Maps a model name to its specific configuration for this engine.
   * This allows admin users to turn on/off individual models. This only stores
   * models whose states are overridden by the admin. When the state is
   * unspecified, or model_configs is empty for this model, the system will
   * decide if this model should be available or not based on the default
   * configuration. For example, a preview model should be disabled by default
   * if the admin has not chosen to enable it.
   *
   * @param string[] $modelConfigs
   */
  public function setModelConfigs($modelConfigs)
  {
    $this->modelConfigs = $modelConfigs;
  }
  /**
   * @return string[]
   */
  public function getModelConfigs()
  {
    return $this->modelConfigs;
  }
  /**
   * Immutable. Identifier. The fully qualified resource name of the engine.
   * This field must be a UTF-8 encoded string with a length limit of 1024
   * characters. Format: `projects/{project}/locations/{location}/collections/{c
   * ollection}/engines/{engine}` engine should be 1-63 characters, and valid
   * characters are /a-z0-9. Otherwise, an INVALID_ARGUMENT error is returned.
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
   * Optional. Observability config for the engine.
   *
   * @param GoogleCloudDiscoveryengineV1alphaObservabilityConfig $observabilityConfig
   */
  public function setObservabilityConfig(GoogleCloudDiscoveryengineV1alphaObservabilityConfig $observabilityConfig)
  {
    $this->observabilityConfig = $observabilityConfig;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaObservabilityConfig
   */
  public function getObservabilityConfig()
  {
    return $this->observabilityConfig;
  }
  /**
   * Optional. The emails of the procurement contacts.
   *
   * @param string[] $procurementContactEmails
   */
  public function setProcurementContactEmails($procurementContactEmails)
  {
    $this->procurementContactEmails = $procurementContactEmails;
  }
  /**
   * @return string[]
   */
  public function getProcurementContactEmails()
  {
    return $this->procurementContactEmails;
  }
  /**
   * Output only. Additional information of a recommendation engine. Only
   * applicable if solution_type is SOLUTION_TYPE_RECOMMENDATION.
   *
   * @param GoogleCloudDiscoveryengineV1alphaEngineRecommendationMetadata $recommendationMetadata
   */
  public function setRecommendationMetadata(GoogleCloudDiscoveryengineV1alphaEngineRecommendationMetadata $recommendationMetadata)
  {
    $this->recommendationMetadata = $recommendationMetadata;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaEngineRecommendationMetadata
   */
  public function getRecommendationMetadata()
  {
    return $this->recommendationMetadata;
  }
  /**
   * Configurations for the Search Engine. Only applicable if solution_type is
   * SOLUTION_TYPE_SEARCH.
   *
   * @param GoogleCloudDiscoveryengineV1alphaEngineSearchEngineConfig $searchEngineConfig
   */
  public function setSearchEngineConfig(GoogleCloudDiscoveryengineV1alphaEngineSearchEngineConfig $searchEngineConfig)
  {
    $this->searchEngineConfig = $searchEngineConfig;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaEngineSearchEngineConfig
   */
  public function getSearchEngineConfig()
  {
    return $this->searchEngineConfig;
  }
  /**
   * Optional. Non-empty default. Session config for the engine.
   *
   * @param GoogleCloudDiscoveryengineV1alphaSessionConfig $sessionConfig
   */
  public function setSessionConfig(GoogleCloudDiscoveryengineV1alphaSessionConfig $sessionConfig)
  {
    $this->sessionConfig = $sessionConfig;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaSessionConfig
   */
  public function getSessionConfig()
  {
    return $this->sessionConfig;
  }
  /**
   * Additional config specs for a `similar-items` engine.
   *
   * @param GoogleCloudDiscoveryengineV1alphaEngineSimilarDocumentsEngineConfig $similarDocumentsConfig
   */
  public function setSimilarDocumentsConfig(GoogleCloudDiscoveryengineV1alphaEngineSimilarDocumentsEngineConfig $similarDocumentsConfig)
  {
    $this->similarDocumentsConfig = $similarDocumentsConfig;
  }
  /**
   * @return GoogleCloudDiscoveryengineV1alphaEngineSimilarDocumentsEngineConfig
   */
  public function getSimilarDocumentsConfig()
  {
    return $this->similarDocumentsConfig;
  }
  /**
   * Required. The solutions of the engine.
   *
   * Accepted values: SOLUTION_TYPE_UNSPECIFIED, SOLUTION_TYPE_RECOMMENDATION,
   * SOLUTION_TYPE_SEARCH, SOLUTION_TYPE_CHAT, SOLUTION_TYPE_GENERATIVE_CHAT,
   * SOLUTION_TYPE_AI_MODE
   *
   * @param self::SOLUTION_TYPE_* $solutionType
   */
  public function setSolutionType($solutionType)
  {
    $this->solutionType = $solutionType;
  }
  /**
   * @return self::SOLUTION_TYPE_*
   */
  public function getSolutionType()
  {
    return $this->solutionType;
  }
  /**
   * Output only. Timestamp the Recommendation Engine was last updated.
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
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDiscoveryengineV1alphaEngine::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaEngine');
