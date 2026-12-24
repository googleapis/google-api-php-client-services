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

class EvaluatedAssetTypeDetail extends \Google\Collection
{
  /**
   * Default value. This value is unused.
   */
  public const ASSET_TYPE_ASSET_TYPE_UNSPECIFIED = 'ASSET_TYPE_UNSPECIFIED';
  /**
   * Primary asset.
   */
  public const ASSET_TYPE_PRIMARY = 'PRIMARY';
  /**
   * Secondary asset.
   */
  public const ASSET_TYPE_SECONDARY = 'SECONDARY';
  protected $collection_key = 'resourceNames';
  /**
   * Output only. Unique identifier of the asset.
   *
   * @var string
   */
  public $assetId;
  /**
   * Output only. Type of the asset (primary or secondary).
   *
   * @var string
   */
  public $assetType;
  protected $evaluatedAttributeDetailsType = EvaluatedAttributeDetail::class;
  protected $evaluatedAttributeDetailsDataType = 'array';
  /**
   * Output only. Filter expression applied to the asset.
   *
   * @var string
   */
  public $filterExpression;
  /**
   * Output only. Names of the resources.
   *
   * @var string[]
   */
  public $resourceNames;
  /**
   * Output only. Type of the resource.
   *
   * @var string
   */
  public $resourceType;

  /**
   * Output only. Unique identifier of the asset.
   *
   * @param string $assetId
   */
  public function setAssetId($assetId)
  {
    $this->assetId = $assetId;
  }
  /**
   * @return string
   */
  public function getAssetId()
  {
    return $this->assetId;
  }
  /**
   * Output only. Type of the asset (primary or secondary).
   *
   * Accepted values: ASSET_TYPE_UNSPECIFIED, PRIMARY, SECONDARY
   *
   * @param self::ASSET_TYPE_* $assetType
   */
  public function setAssetType($assetType)
  {
    $this->assetType = $assetType;
  }
  /**
   * @return self::ASSET_TYPE_*
   */
  public function getAssetType()
  {
    return $this->assetType;
  }
  /**
   * Output only. Details of the evaluated attributes of the resource.
   *
   * @param EvaluatedAttributeDetail[] $evaluatedAttributeDetails
   */
  public function setEvaluatedAttributeDetails($evaluatedAttributeDetails)
  {
    $this->evaluatedAttributeDetails = $evaluatedAttributeDetails;
  }
  /**
   * @return EvaluatedAttributeDetail[]
   */
  public function getEvaluatedAttributeDetails()
  {
    return $this->evaluatedAttributeDetails;
  }
  /**
   * Output only. Filter expression applied to the asset.
   *
   * @param string $filterExpression
   */
  public function setFilterExpression($filterExpression)
  {
    $this->filterExpression = $filterExpression;
  }
  /**
   * @return string
   */
  public function getFilterExpression()
  {
    return $this->filterExpression;
  }
  /**
   * Output only. Names of the resources.
   *
   * @param string[] $resourceNames
   */
  public function setResourceNames($resourceNames)
  {
    $this->resourceNames = $resourceNames;
  }
  /**
   * @return string[]
   */
  public function getResourceNames()
  {
    return $this->resourceNames;
  }
  /**
   * Output only. Type of the resource.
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
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(EvaluatedAssetTypeDetail::class, 'Google_Service_CloudAuditManager_EvaluatedAssetTypeDetail');
