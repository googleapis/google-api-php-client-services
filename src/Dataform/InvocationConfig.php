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

namespace Google\Service\Dataform;

class InvocationConfig extends \Google\Collection
{
  /**
   * Default. Yaml value from `workflow_settings.yaml` is used.
   */
  public const EFFECTIVE_LINEAGE_EMISSION_MODE_LINEAGE_EMISSION_MODE_UNSPECIFIED = 'LINEAGE_EMISSION_MODE_UNSPECIFIED';
  /**
   * Emit OpenLineage events for this invocation.
   */
  public const EFFECTIVE_LINEAGE_EMISSION_MODE_ENABLED = 'ENABLED';
  /**
   * Suppress OpenLineage events for this invocation.
   */
  public const EFFECTIVE_LINEAGE_EMISSION_MODE_DISABLED = 'DISABLED';
  /**
   * Default value.
   */
  public const EXECUTION_MODE_EXECUTION_MODE_UNSPECIFIED = 'EXECUTION_MODE_UNSPECIFIED';
  /**
   * Default execution mode, which runs all actions except unit tests. Same as
   * ALL_EXCEPT_UNIT_TESTS.
   */
  public const EXECUTION_MODE_DEFAULT = 'DEFAULT';
  /**
   * Run all actions except unit tests.
   */
  public const EXECUTION_MODE_ALL_EXCEPT_UNIT_TESTS = 'ALL_EXCEPT_UNIT_TESTS';
  /**
   * Run unit tests only.
   */
  public const EXECUTION_MODE_UNIT_TESTS_ONLY = 'UNIT_TESTS_ONLY';
  /**
   * Default. Yaml value from `workflow_settings.yaml` is used.
   */
  public const LINEAGE_EMISSION_MODE_LINEAGE_EMISSION_MODE_UNSPECIFIED = 'LINEAGE_EMISSION_MODE_UNSPECIFIED';
  /**
   * Emit OpenLineage events for this invocation.
   */
  public const LINEAGE_EMISSION_MODE_ENABLED = 'ENABLED';
  /**
   * Suppress OpenLineage events for this invocation.
   */
  public const LINEAGE_EMISSION_MODE_DISABLED = 'DISABLED';
  /**
   * Default value. This value is unused.
   */
  public const QUERY_PRIORITY_QUERY_PRIORITY_UNSPECIFIED = 'QUERY_PRIORITY_UNSPECIFIED';
  /**
   * Query will be executed in BigQuery with interactive priority. More
   * information can be found at https://cloud.google.com/bigquery/docs/running-
   * queries#queries.
   */
  public const QUERY_PRIORITY_INTERACTIVE = 'INTERACTIVE';
  /**
   * Query will be executed in BigQuery with batch priority. More information
   * can be found at https://cloud.google.com/bigquery/docs/running-
   * queries#batchqueries.
   */
  public const QUERY_PRIORITY_BATCH = 'BATCH';
  protected $collection_key = 'includedTargets';
  /**
   * Optional. Maximum number of actions that can be executed concurrently.
   *
   * @var int
   */
  public $concurrentActionsLimit;
  /**
   * Output only. Indicates whether OpenLineage events are emitted for actions
   * in this workflow invocation. Reflects the resolved emission state (from
   * `workflow_settings.yaml` and `lineage_emission_mode`).
   *
   * @var string
   */
  public $effectiveLineageEmissionMode;
  protected $endUserAuthConfigType = EndUserAuthenticationConfig::class;
  protected $endUserAuthConfigDataType = '';
  /**
   * Optional. Specifies the execution mode for the workflow invocation.
   *
   * @var string
   */
  public $executionMode;
  /**
   * Optional. When set to true, any incremental tables will be fully refreshed.
   *
   * @var bool
   */
  public $fullyRefreshIncrementalTablesEnabled;
  /**
   * Optional. The set of tags to include.
   *
   * @var string[]
   */
  public $includedTags;
  protected $includedTargetsType = Target::class;
  protected $includedTargetsDataType = 'array';
  /**
   * Optional. Override for OpenLineage emission (set on an invocation or a
   * WorkflowConfig).
   *
   * @var string
   */
  public $lineageEmissionMode;
  /**
   * Optional. Specifies the priority for query execution in BigQuery. More
   * information can be found at https://cloud.google.com/bigquery/docs/running-
   * queries#queries.
   *
   * @var string
   */
  public $queryPriority;
  /**
   * Optional. The service account to run workflow invocations under.
   *
   * @var string
   */
  public $serviceAccount;
  /**
   * Optional. When set to true, transitive dependencies of included actions
   * will be executed.
   *
   * @var bool
   */
  public $transitiveDependenciesIncluded;
  /**
   * Optional. When set to true, transitive dependents of included actions will
   * be executed.
   *
   * @var bool
   */
  public $transitiveDependentsIncluded;

  /**
   * Optional. Maximum number of actions that can be executed concurrently.
   *
   * @param int $concurrentActionsLimit
   */
  public function setConcurrentActionsLimit($concurrentActionsLimit)
  {
    $this->concurrentActionsLimit = $concurrentActionsLimit;
  }
  /**
   * @return int
   */
  public function getConcurrentActionsLimit()
  {
    return $this->concurrentActionsLimit;
  }
  /**
   * Output only. Indicates whether OpenLineage events are emitted for actions
   * in this workflow invocation. Reflects the resolved emission state (from
   * `workflow_settings.yaml` and `lineage_emission_mode`).
   *
   * Accepted values: LINEAGE_EMISSION_MODE_UNSPECIFIED, ENABLED, DISABLED
   *
   * @param self::EFFECTIVE_LINEAGE_EMISSION_MODE_* $effectiveLineageEmissionMode
   */
  public function setEffectiveLineageEmissionMode($effectiveLineageEmissionMode)
  {
    $this->effectiveLineageEmissionMode = $effectiveLineageEmissionMode;
  }
  /**
   * @return self::EFFECTIVE_LINEAGE_EMISSION_MODE_*
   */
  public function getEffectiveLineageEmissionMode()
  {
    return $this->effectiveLineageEmissionMode;
  }
  /**
   * Optional. Configuration for end user authentication. Do not set if
   * `service_account` is used.
   *
   * @param EndUserAuthenticationConfig $endUserAuthConfig
   */
  public function setEndUserAuthConfig(EndUserAuthenticationConfig $endUserAuthConfig)
  {
    $this->endUserAuthConfig = $endUserAuthConfig;
  }
  /**
   * @return EndUserAuthenticationConfig
   */
  public function getEndUserAuthConfig()
  {
    return $this->endUserAuthConfig;
  }
  /**
   * Optional. Specifies the execution mode for the workflow invocation.
   *
   * Accepted values: EXECUTION_MODE_UNSPECIFIED, DEFAULT,
   * ALL_EXCEPT_UNIT_TESTS, UNIT_TESTS_ONLY
   *
   * @param self::EXECUTION_MODE_* $executionMode
   */
  public function setExecutionMode($executionMode)
  {
    $this->executionMode = $executionMode;
  }
  /**
   * @return self::EXECUTION_MODE_*
   */
  public function getExecutionMode()
  {
    return $this->executionMode;
  }
  /**
   * Optional. When set to true, any incremental tables will be fully refreshed.
   *
   * @param bool $fullyRefreshIncrementalTablesEnabled
   */
  public function setFullyRefreshIncrementalTablesEnabled($fullyRefreshIncrementalTablesEnabled)
  {
    $this->fullyRefreshIncrementalTablesEnabled = $fullyRefreshIncrementalTablesEnabled;
  }
  /**
   * @return bool
   */
  public function getFullyRefreshIncrementalTablesEnabled()
  {
    return $this->fullyRefreshIncrementalTablesEnabled;
  }
  /**
   * Optional. The set of tags to include.
   *
   * @param string[] $includedTags
   */
  public function setIncludedTags($includedTags)
  {
    $this->includedTags = $includedTags;
  }
  /**
   * @return string[]
   */
  public function getIncludedTags()
  {
    return $this->includedTags;
  }
  /**
   * Optional. The set of action identifiers to include.
   *
   * @param Target[] $includedTargets
   */
  public function setIncludedTargets($includedTargets)
  {
    $this->includedTargets = $includedTargets;
  }
  /**
   * @return Target[]
   */
  public function getIncludedTargets()
  {
    return $this->includedTargets;
  }
  /**
   * Optional. Override for OpenLineage emission (set on an invocation or a
   * WorkflowConfig).
   *
   * Accepted values: LINEAGE_EMISSION_MODE_UNSPECIFIED, ENABLED, DISABLED
   *
   * @param self::LINEAGE_EMISSION_MODE_* $lineageEmissionMode
   */
  public function setLineageEmissionMode($lineageEmissionMode)
  {
    $this->lineageEmissionMode = $lineageEmissionMode;
  }
  /**
   * @return self::LINEAGE_EMISSION_MODE_*
   */
  public function getLineageEmissionMode()
  {
    return $this->lineageEmissionMode;
  }
  /**
   * Optional. Specifies the priority for query execution in BigQuery. More
   * information can be found at https://cloud.google.com/bigquery/docs/running-
   * queries#queries.
   *
   * Accepted values: QUERY_PRIORITY_UNSPECIFIED, INTERACTIVE, BATCH
   *
   * @param self::QUERY_PRIORITY_* $queryPriority
   */
  public function setQueryPriority($queryPriority)
  {
    $this->queryPriority = $queryPriority;
  }
  /**
   * @return self::QUERY_PRIORITY_*
   */
  public function getQueryPriority()
  {
    return $this->queryPriority;
  }
  /**
   * Optional. The service account to run workflow invocations under.
   *
   * @param string $serviceAccount
   */
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  /**
   * @return string
   */
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  /**
   * Optional. When set to true, transitive dependencies of included actions
   * will be executed.
   *
   * @param bool $transitiveDependenciesIncluded
   */
  public function setTransitiveDependenciesIncluded($transitiveDependenciesIncluded)
  {
    $this->transitiveDependenciesIncluded = $transitiveDependenciesIncluded;
  }
  /**
   * @return bool
   */
  public function getTransitiveDependenciesIncluded()
  {
    return $this->transitiveDependenciesIncluded;
  }
  /**
   * Optional. When set to true, transitive dependents of included actions will
   * be executed.
   *
   * @param bool $transitiveDependentsIncluded
   */
  public function setTransitiveDependentsIncluded($transitiveDependentsIncluded)
  {
    $this->transitiveDependentsIncluded = $transitiveDependentsIncluded;
  }
  /**
   * @return bool
   */
  public function getTransitiveDependentsIncluded()
  {
    return $this->transitiveDependentsIncluded;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(InvocationConfig::class, 'Google_Service_Dataform_InvocationConfig');
