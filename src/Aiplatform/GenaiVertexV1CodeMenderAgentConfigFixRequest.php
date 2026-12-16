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

namespace Google\Service\Aiplatform;

class GenaiVertexV1CodeMenderAgentConfigFixRequest extends \Google\Collection
{
  protected $collection_key = 'sourceFiles';
  /**
   * Additional context or custom instructions provided by the user to guide the
   * patch generation process.
   *
   * @var string
   */
  public $description;
  /**
   * The identifier of the specific security finding to be remediated. This ID
   * maps to a previously discovered vulnerability.
   *
   * @var string
   */
  public $findingId;
  /**
   * Whether pre-fix triage should evaluate reachability, mitigations, and
   * scanner context before editing source code (used for unverified imported
   * findings).
   *
   * @var bool
   */
  public $preFixTriage;
  protected $sourceFilesType = GenaiVertexV1CodeMenderAgentConfigFileContent::class;
  protected $sourceFilesDataType = 'array';

  /**
   * Additional context or custom instructions provided by the user to guide the
   * patch generation process.
   *
   * @param string $description
   */
  public function setDescription($description)
  {
    $this->description = $description;
  }
  /**
   * @return string
   */
  public function getDescription()
  {
    return $this->description;
  }
  /**
   * The identifier of the specific security finding to be remediated. This ID
   * maps to a previously discovered vulnerability.
   *
   * @param string $findingId
   */
  public function setFindingId($findingId)
  {
    $this->findingId = $findingId;
  }
  /**
   * @return string
   */
  public function getFindingId()
  {
    return $this->findingId;
  }
  /**
   * Whether pre-fix triage should evaluate reachability, mitigations, and
   * scanner context before editing source code (used for unverified imported
   * findings).
   *
   * @param bool $preFixTriage
   */
  public function setPreFixTriage($preFixTriage)
  {
    $this->preFixTriage = $preFixTriage;
  }
  /**
   * @return bool
   */
  public function getPreFixTriage()
  {
    return $this->preFixTriage;
  }
  /**
   * A list of source files providing context for the remediation. These files
   * are typically the ones containing the identified vulnerability.
   *
   * @param GenaiVertexV1CodeMenderAgentConfigFileContent[] $sourceFiles
   */
  public function setSourceFiles($sourceFiles)
  {
    $this->sourceFiles = $sourceFiles;
  }
  /**
   * @return GenaiVertexV1CodeMenderAgentConfigFileContent[]
   */
  public function getSourceFiles()
  {
    return $this->sourceFiles;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GenaiVertexV1CodeMenderAgentConfigFixRequest::class, 'Google_Service_Aiplatform_GenaiVertexV1CodeMenderAgentConfigFixRequest');
