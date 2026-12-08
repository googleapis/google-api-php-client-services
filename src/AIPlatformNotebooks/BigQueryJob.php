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

namespace Google\Service\AIPlatformNotebooks;

class BigQueryJob extends \Google\Model
{
  /**
   * Not used.
   */
  public const FAILURE_REASON_FAILURE_REASON_UNSPECIFIED = 'FAILURE_REASON_UNSPECIFIED';
  /**
   * Access was denied.
   */
  public const FAILURE_REASON_ACCESS_DENIED = 'ACCESS_DENIED';
  /**
   * A resource was not found.
   */
  public const FAILURE_REASON_NOT_FOUND = 'NOT_FOUND';
  /**
   * BigQuery rejected the request.
   */
  public const FAILURE_REASON_INVALID_REQUEST = 'INVALID_REQUEST';
  /**
   * A quota or rate limit was exceeded.
   */
  public const FAILURE_REASON_QUOTA_EXCEEDED = 'QUOTA_EXCEEDED';
  /**
   * Any other failure.
   */
  public const FAILURE_REASON_OTHER_FAILURE = 'OTHER_FAILURE';
  /**
   * The query needed more resources than it was allowed.
   */
  public const FAILURE_REASON_RESOURCES_EXCEEDED = 'RESOURCES_EXCEEDED';
  /**
   * The query's results were too large to return.
   */
  public const FAILURE_REASON_RESPONSE_TOO_LARGE = 'RESPONSE_TOO_LARGE';
  /**
   * Billing isn't enabled for the project that runs the query.
   */
  public const FAILURE_REASON_BILLING_NOT_ENABLED = 'BILLING_NOT_ENABLED';
  /**
   * A policy blocked the query.
   */
  public const FAILURE_REASON_POLICY_VIOLATION = 'POLICY_VIOLATION';
  /**
   * An error inside BigQuery.
   */
  public const FAILURE_REASON_BACKEND_ERROR = 'BACKEND_ERROR';
  /**
   * Not used.
   */
  public const OUTCOME_OUTCOME_UNSPECIFIED = 'OUTCOME_UNSPECIFIED';
  /**
   * The query succeeded.
   */
  public const OUTCOME_SUCCEEDED = 'SUCCEEDED';
  /**
   * The query failed.
   */
  public const OUTCOME_FAILED = 'FAILED';
  /**
   * The user cancelled the query.
   */
  public const OUTCOME_CANCELLED = 'CANCELLED';
  /**
   * The plugin stopped waiting for the query to finish.
   */
  public const OUTCOME_TIMED_OUT = 'TIMED_OUT';
  /**
   * Not used.
   */
  public const STATEMENT_KIND_STATEMENT_KIND_UNSPECIFIED = 'STATEMENT_KIND_UNSPECIFIED';
  /**
   * A SELECT statement.
   */
  public const STATEMENT_KIND_SELECT = 'SELECT';
  /**
   * A data manipulation statement.
   */
  public const STATEMENT_KIND_DML = 'DML';
  /**
   * A data definition statement.
   */
  public const STATEMENT_KIND_DDL = 'DDL';
  /**
   * A multi-statement script.
   */
  public const STATEMENT_KIND_SCRIPT = 'SCRIPT';
  /**
   * Any other statement.
   */
  public const STATEMENT_KIND_OTHER_STATEMENT = 'OTHER_STATEMENT';
  /**
   * Not used.
   */
  public const SURFACE_SURFACE_UNSPECIFIED = 'SURFACE_UNSPECIFIED';
  /**
   * The query editor.
   */
  public const SURFACE_QUERY_EDITOR = 'QUERY_EDITOR';
  /**
   * Generate statistics in a table's details.
   */
  public const SURFACE_TABLE_STATS = 'TABLE_STATS';
  /**
   * Whether BigQuery answered from its cache of query results.
   *
   * @var bool
   */
  public $cacheHit;
  /**
   * Optional. Time from submitting the query until it ended, in milliseconds.
   *
   * @var string
   */
  public $durationMs;
  /**
   * Optional. Why the query failed. Set only when it failed.
   *
   * @var string
   */
  public $failureReason;
  /**
   * Required. How the query ended.
   *
   * @var string
   */
  public $outcome;
  /**
   * Bytes that BigQuery reported as processed.
   *
   * @var string
   */
  public $processedBytes;
  /**
   * Whether the query editor ran only the selected text.
   *
   * @var bool
   */
  public $ranSelection;
  /**
   * Optional. The kind of statement. Set whatever the outcome when the kind is
   * known.
   *
   * @var string
   */
  public $statementKind;
  /**
   * Required. Where in the plugin the query ran.
   *
   * @var string
   */
  public $surface;

  /**
   * Whether BigQuery answered from its cache of query results.
   *
   * @param bool $cacheHit
   */
  public function setCacheHit($cacheHit)
  {
    $this->cacheHit = $cacheHit;
  }
  /**
   * @return bool
   */
  public function getCacheHit()
  {
    return $this->cacheHit;
  }
  /**
   * Optional. Time from submitting the query until it ended, in milliseconds.
   *
   * @param string $durationMs
   */
  public function setDurationMs($durationMs)
  {
    $this->durationMs = $durationMs;
  }
  /**
   * @return string
   */
  public function getDurationMs()
  {
    return $this->durationMs;
  }
  /**
   * Optional. Why the query failed. Set only when it failed.
   *
   * Accepted values: FAILURE_REASON_UNSPECIFIED, ACCESS_DENIED, NOT_FOUND,
   * INVALID_REQUEST, QUOTA_EXCEEDED, OTHER_FAILURE, RESOURCES_EXCEEDED,
   * RESPONSE_TOO_LARGE, BILLING_NOT_ENABLED, POLICY_VIOLATION, BACKEND_ERROR
   *
   * @param self::FAILURE_REASON_* $failureReason
   */
  public function setFailureReason($failureReason)
  {
    $this->failureReason = $failureReason;
  }
  /**
   * @return self::FAILURE_REASON_*
   */
  public function getFailureReason()
  {
    return $this->failureReason;
  }
  /**
   * Required. How the query ended.
   *
   * Accepted values: OUTCOME_UNSPECIFIED, SUCCEEDED, FAILED, CANCELLED,
   * TIMED_OUT
   *
   * @param self::OUTCOME_* $outcome
   */
  public function setOutcome($outcome)
  {
    $this->outcome = $outcome;
  }
  /**
   * @return self::OUTCOME_*
   */
  public function getOutcome()
  {
    return $this->outcome;
  }
  /**
   * Bytes that BigQuery reported as processed.
   *
   * @param string $processedBytes
   */
  public function setProcessedBytes($processedBytes)
  {
    $this->processedBytes = $processedBytes;
  }
  /**
   * @return string
   */
  public function getProcessedBytes()
  {
    return $this->processedBytes;
  }
  /**
   * Whether the query editor ran only the selected text.
   *
   * @param bool $ranSelection
   */
  public function setRanSelection($ranSelection)
  {
    $this->ranSelection = $ranSelection;
  }
  /**
   * @return bool
   */
  public function getRanSelection()
  {
    return $this->ranSelection;
  }
  /**
   * Optional. The kind of statement. Set whatever the outcome when the kind is
   * known.
   *
   * Accepted values: STATEMENT_KIND_UNSPECIFIED, SELECT, DML, DDL, SCRIPT,
   * OTHER_STATEMENT
   *
   * @param self::STATEMENT_KIND_* $statementKind
   */
  public function setStatementKind($statementKind)
  {
    $this->statementKind = $statementKind;
  }
  /**
   * @return self::STATEMENT_KIND_*
   */
  public function getStatementKind()
  {
    return $this->statementKind;
  }
  /**
   * Required. Where in the plugin the query ran.
   *
   * Accepted values: SURFACE_UNSPECIFIED, QUERY_EDITOR, TABLE_STATS
   *
   * @param self::SURFACE_* $surface
   */
  public function setSurface($surface)
  {
    $this->surface = $surface;
  }
  /**
   * @return self::SURFACE_*
   */
  public function getSurface()
  {
    return $this->surface;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(BigQueryJob::class, 'Google_Service_AIPlatformNotebooks_BigQueryJob');
