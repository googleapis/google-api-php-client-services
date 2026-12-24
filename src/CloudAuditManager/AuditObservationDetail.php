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

namespace Google\Service\CloudAuditManager;

class AuditObservationDetail extends \Google\Collection
{
  /**
   * Default value. This value is unused.
   */
  public const EVALUATION_STATE_EVALUATION_STATE_UNSPECIFIED = 'EVALUATION_STATE_UNSPECIFIED';
  /**
   * The evaluation passed.
   */
  public const EVALUATION_STATE_EVALUATION_STATE_COMPLIANT = 'EVALUATION_STATE_COMPLIANT';
  /**
   * The evaluation detected a violation.
   */
  public const EVALUATION_STATE_EVALUATION_STATE_VIOLATION = 'EVALUATION_STATE_VIOLATION';
  /**
   * An error was encountered during evaluation.
   */
  public const EVALUATION_STATE_EVALUATION_STATE_ERROR = 'EVALUATION_STATE_ERROR';
  /**
   * The evaluation is inconclusive. This state occurs when Audit Manager can't
   * determine the compliance state of the control.
   */
  public const EVALUATION_STATE_EVALUATION_STATE_INCONCLUSIVE = 'EVALUATION_STATE_INCONCLUSIVE';
  /**
   * The evaluation isn't supported.
   */
  public const EVALUATION_STATE_EVALUATION_STATE_NOT_SUPPORTED = 'EVALUATION_STATE_NOT_SUPPORTED';
  /**
   * Default value. This value is unused.
   */
  public const MEASUREMENT_TYPE_MEASUREMENT_TYPE_UNSPECIFIED = 'MEASUREMENT_TYPE_UNSPECIFIED';
  /**
   * Sourced from REST API control evaluation.
   */
  public const MEASUREMENT_TYPE_REST_API = 'REST_API';
  /**
   * Sourced from Cloud Asset Inventory compliance checks.
   */
  public const MEASUREMENT_TYPE_CAI = 'CAI';
  /**
   * Sourced from multi-asset control evaluation.
   */
  public const MEASUREMENT_TYPE_MULTI_ASSET = 'MULTI_ASSET';
  /**
   * Sourced from custom detector algorithm.
   */
  public const MEASUREMENT_TYPE_CUSTOM = 'CUSTOM';
  /**
   * Sourced from manual audit guide.
   */
  public const MEASUREMENT_TYPE_MANUAL = 'MANUAL';
  /**
   * Default value. This value is unused.
   */
  public const REVIEW_STATE_REVIEW_STATE_UNSPECIFIED = 'REVIEW_STATE_UNSPECIFIED';
  /**
   * Evaluation or evidence gathering was completed.
   */
  public const REVIEW_STATE_REVIEW_STATE_REVIEWED = 'REVIEW_STATE_REVIEWED';
  /**
   * An error was encountered during evaluation or evidence gathering.
   */
  public const REVIEW_STATE_REVIEW_STATE_ERROR = 'REVIEW_STATE_ERROR';
  /**
   * Automated evaluation or evidence gathering isn't possible for this item,
   * and you must complete a manual review.
   */
  public const REVIEW_STATE_REVIEW_STATE_MANUAL_REVIEW_NEEDED = 'REVIEW_STATE_MANUAL_REVIEW_NEEDED';
  /**
   * A review isn't supported.
   */
  public const REVIEW_STATE_REVIEW_STATE_NOT_SUPPORTED = 'REVIEW_STATE_NOT_SUPPORTED';
  protected $collection_key = 'evaluatedAssetTypeDetails';
  /**
   * Output only. The actual value of the measured field on the resource.
   *
   * @var string
   */
  public $actualValue;
  /**
   * Output only. The display name of the cloud control.
   *
   * @var string
   */
  public $cloudControlDisplayName;
  /**
   * Output only. The resource name of the cloud control.
   *
   * @var string
   */
  public $cloudControlResourceName;
  /**
   * Output only. Instructions to resolve the observation.
   *
   * @var string
   */
  public $customerRemediationInstructions;
  protected $evaluatedAssetTypeDetailsType = EvaluatedAssetTypeDetail::class;
  protected $evaluatedAssetTypeDetailsDataType = 'array';
  /**
   * Output only. The evaluation state of the observation.
   *
   * @var string
   */
  public $evaluationState;
  /**
   * Output only. The path to the evidence in your Cloud Storage bucket.
   *
   * @var string
   */
  public $evidencePath;
  /**
   * Output only. A human-readable description of the expectation. This field is
   * set only for manual measurements and data extraction constraints.
   *
   * @var string
   */
  public $expectationDescription;
  /**
   * Output only. The expected value of the measured field.
   *
   * @var string
   */
  public $expectedValue;
  /**
   * Output only. A human-readable description of the expression that was
   * evaluated for the observation.
   *
   * @var string
   */
  public $expressionDescription;
  /**
   * Output only. The hierarchy of the attribute that's measured. For example,
   * `attribute1 -> attribute2 -> attribute3`.
   *
   * @var string
   */
  public $measuredField;
  /**
   * Output only. The unique identifier of the measurement.
   *
   * @var string
   */
  public $measurementId;
  /**
   * Output only. The source type of the measurement.
   *
   * @var string
   */
  public $measurementType;
  /**
   * Output only. The unique identifier of the observation.
   *
   * @var string
   */
  public $observationId;
  /**
   * Output only. The name of the audited resource.
   *
   * @var string
   */
  public $resourceName;
  /**
   * Output only. The type of the audited resource.
   *
   * @var string
   */
  public $resourceType;
  /**
   * Output only. The review state of the observation.
   *
   * @var string
   */
  public $reviewState;
  /**
   * Output only. The name of the Google Cloud service that the audited resource
   * belongs to.
   *
   * @var string
   */
  public $serviceName;

  /**
   * Output only. The actual value of the measured field on the resource.
   *
   * @param string $actualValue
   */
  public function setActualValue($actualValue)
  {
    $this->actualValue = $actualValue;
  }
  /**
   * @return string
   */
  public function getActualValue()
  {
    return $this->actualValue;
  }
  /**
   * Output only. The display name of the cloud control.
   *
   * @param string $cloudControlDisplayName
   */
  public function setCloudControlDisplayName($cloudControlDisplayName)
  {
    $this->cloudControlDisplayName = $cloudControlDisplayName;
  }
  /**
   * @return string
   */
  public function getCloudControlDisplayName()
  {
    return $this->cloudControlDisplayName;
  }
  /**
   * Output only. The resource name of the cloud control.
   *
   * @param string $cloudControlResourceName
   */
  public function setCloudControlResourceName($cloudControlResourceName)
  {
    $this->cloudControlResourceName = $cloudControlResourceName;
  }
  /**
   * @return string
   */
  public function getCloudControlResourceName()
  {
    return $this->cloudControlResourceName;
  }
  /**
   * Output only. Instructions to resolve the observation.
   *
   * @param string $customerRemediationInstructions
   */
  public function setCustomerRemediationInstructions($customerRemediationInstructions)
  {
    $this->customerRemediationInstructions = $customerRemediationInstructions;
  }
  /**
   * @return string
   */
  public function getCustomerRemediationInstructions()
  {
    return $this->customerRemediationInstructions;
  }
  /**
   * Output only. The evaluated asset types and their instances.
   *
   * @param EvaluatedAssetTypeDetail[] $evaluatedAssetTypeDetails
   */
  public function setEvaluatedAssetTypeDetails($evaluatedAssetTypeDetails)
  {
    $this->evaluatedAssetTypeDetails = $evaluatedAssetTypeDetails;
  }
  /**
   * @return EvaluatedAssetTypeDetail[]
   */
  public function getEvaluatedAssetTypeDetails()
  {
    return $this->evaluatedAssetTypeDetails;
  }
  /**
   * Output only. The evaluation state of the observation.
   *
   * Accepted values: EVALUATION_STATE_UNSPECIFIED, EVALUATION_STATE_COMPLIANT,
   * EVALUATION_STATE_VIOLATION, EVALUATION_STATE_ERROR,
   * EVALUATION_STATE_INCONCLUSIVE, EVALUATION_STATE_NOT_SUPPORTED
   *
   * @param self::EVALUATION_STATE_* $evaluationState
   */
  public function setEvaluationState($evaluationState)
  {
    $this->evaluationState = $evaluationState;
  }
  /**
   * @return self::EVALUATION_STATE_*
   */
  public function getEvaluationState()
  {
    return $this->evaluationState;
  }
  /**
   * Output only. The path to the evidence in your Cloud Storage bucket.
   *
   * @param string $evidencePath
   */
  public function setEvidencePath($evidencePath)
  {
    $this->evidencePath = $evidencePath;
  }
  /**
   * @return string
   */
  public function getEvidencePath()
  {
    return $this->evidencePath;
  }
  /**
   * Output only. A human-readable description of the expectation. This field is
   * set only for manual measurements and data extraction constraints.
   *
   * @param string $expectationDescription
   */
  public function setExpectationDescription($expectationDescription)
  {
    $this->expectationDescription = $expectationDescription;
  }
  /**
   * @return string
   */
  public function getExpectationDescription()
  {
    return $this->expectationDescription;
  }
  /**
   * Output only. The expected value of the measured field.
   *
   * @param string $expectedValue
   */
  public function setExpectedValue($expectedValue)
  {
    $this->expectedValue = $expectedValue;
  }
  /**
   * @return string
   */
  public function getExpectedValue()
  {
    return $this->expectedValue;
  }
  /**
   * Output only. A human-readable description of the expression that was
   * evaluated for the observation.
   *
   * @param string $expressionDescription
   */
  public function setExpressionDescription($expressionDescription)
  {
    $this->expressionDescription = $expressionDescription;
  }
  /**
   * @return string
   */
  public function getExpressionDescription()
  {
    return $this->expressionDescription;
  }
  /**
   * Output only. The hierarchy of the attribute that's measured. For example,
   * `attribute1 -> attribute2 -> attribute3`.
   *
   * @param string $measuredField
   */
  public function setMeasuredField($measuredField)
  {
    $this->measuredField = $measuredField;
  }
  /**
   * @return string
   */
  public function getMeasuredField()
  {
    return $this->measuredField;
  }
  /**
   * Output only. The unique identifier of the measurement.
   *
   * @param string $measurementId
   */
  public function setMeasurementId($measurementId)
  {
    $this->measurementId = $measurementId;
  }
  /**
   * @return string
   */
  public function getMeasurementId()
  {
    return $this->measurementId;
  }
  /**
   * Output only. The source type of the measurement.
   *
   * Accepted values: MEASUREMENT_TYPE_UNSPECIFIED, REST_API, CAI, MULTI_ASSET,
   * CUSTOM, MANUAL
   *
   * @param self::MEASUREMENT_TYPE_* $measurementType
   */
  public function setMeasurementType($measurementType)
  {
    $this->measurementType = $measurementType;
  }
  /**
   * @return self::MEASUREMENT_TYPE_*
   */
  public function getMeasurementType()
  {
    return $this->measurementType;
  }
  /**
   * Output only. The unique identifier of the observation.
   *
   * @param string $observationId
   */
  public function setObservationId($observationId)
  {
    $this->observationId = $observationId;
  }
  /**
   * @return string
   */
  public function getObservationId()
  {
    return $this->observationId;
  }
  /**
   * Output only. The name of the audited resource.
   *
   * @param string $resourceName
   */
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  /**
   * @return string
   */
  public function getResourceName()
  {
    return $this->resourceName;
  }
  /**
   * Output only. The type of the audited resource.
   *
   * @param string $resourceType
   */
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  /**
   * @return string
   */
  public function getResourceType()
  {
    return $this->resourceType;
  }
  /**
   * Output only. The review state of the observation.
   *
   * Accepted values: REVIEW_STATE_UNSPECIFIED, REVIEW_STATE_REVIEWED,
   * REVIEW_STATE_ERROR, REVIEW_STATE_MANUAL_REVIEW_NEEDED,
   * REVIEW_STATE_NOT_SUPPORTED
   *
   * @param self::REVIEW_STATE_* $reviewState
   */
  public function setReviewState($reviewState)
  {
    $this->reviewState = $reviewState;
  }
  /**
   * @return self::REVIEW_STATE_*
   */
  public function getReviewState()
  {
    return $this->reviewState;
  }
  /**
   * Output only. The name of the Google Cloud service that the audited resource
   * belongs to.
   *
   * @param string $serviceName
   */
  public function setServiceName($serviceName)
  {
    $this->serviceName = $serviceName;
  }
  /**
   * @return string
   */
  public function getServiceName()
  {
    return $this->serviceName;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(AuditObservationDetail::class, 'Google_Service_CloudAuditManager_AuditObservationDetail');
