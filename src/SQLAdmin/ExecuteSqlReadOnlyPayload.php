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

namespace Google\Service\SQLAdmin;

class ExecuteSqlReadOnlyPayload extends \Google\Model
{
  /**
   * Optional. When set to true, the API caller identity associated with the
   * request is used for database authentication. The API caller must be an IAM
   * user in the database.
   *
   * @var bool
   */
  public $autoIamAuthn;
  /**
   * Optional. Name of the database on which the statement will be executed. For
   * Postgres and SQL Server it's required, for MySQL it's optional.
   *
   * @var string
   */
  public $database;
  /**
   * Optional. The resource name of the Secret Manager secret holding the
   * password for the user to log into the database. The secret should be
   * created using the regional endpoint (for API) or from the Regional Secrets
   * page (for UI), and stored in the same region as the Cloud SQL instance. The
   * expected resource name format is `projects/{project}/locations/{location}/s
   * ecrets/{secret}/versions/{secret_version}`. This field is used together
   * with the `user` field. The secret resource name will not be stored.
   *
   * @var string
   */
  public $passwordSecretVersion;
  /**
   * Optional. The maximum number of rows returned per SQL statement.
   *
   * @var string
   */
  public $rowLimit;
  /**
   * Required. SQL statements to run on the database. It can be a single
   * statement or a sequence of statements separated by semicolons.
   *
   * @var string
   */
  public $sqlStatement;
  /**
   * Optional. The name of an existing database user to connect to the database.
   * When `auto_iam_authn` is set to true, this field is ignored and the API
   * caller's IAM user is used.
   *
   * @var string
   */
  public $user;

  /**
   * Optional. When set to true, the API caller identity associated with the
   * request is used for database authentication. The API caller must be an IAM
   * user in the database.
   *
   * @param bool $autoIamAuthn
   */
  public function setAutoIamAuthn($autoIamAuthn)
  {
    $this->autoIamAuthn = $autoIamAuthn;
  }
  /**
   * @return bool
   */
  public function getAutoIamAuthn()
  {
    return $this->autoIamAuthn;
  }
  /**
   * Optional. Name of the database on which the statement will be executed. For
   * Postgres and SQL Server it's required, for MySQL it's optional.
   *
   * @param string $database
   */
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  /**
   * @return string
   */
  public function getDatabase()
  {
    return $this->database;
  }
  /**
   * Optional. The resource name of the Secret Manager secret holding the
   * password for the user to log into the database. The secret should be
   * created using the regional endpoint (for API) or from the Regional Secrets
   * page (for UI), and stored in the same region as the Cloud SQL instance. The
   * expected resource name format is `projects/{project}/locations/{location}/s
   * ecrets/{secret}/versions/{secret_version}`. This field is used together
   * with the `user` field. The secret resource name will not be stored.
   *
   * @param string $passwordSecretVersion
   */
  public function setPasswordSecretVersion($passwordSecretVersion)
  {
    $this->passwordSecretVersion = $passwordSecretVersion;
  }
  /**
   * @return string
   */
  public function getPasswordSecretVersion()
  {
    return $this->passwordSecretVersion;
  }
  /**
   * Optional. The maximum number of rows returned per SQL statement.
   *
   * @param string $rowLimit
   */
  public function setRowLimit($rowLimit)
  {
    $this->rowLimit = $rowLimit;
  }
  /**
   * @return string
   */
  public function getRowLimit()
  {
    return $this->rowLimit;
  }
  /**
   * Required. SQL statements to run on the database. It can be a single
   * statement or a sequence of statements separated by semicolons.
   *
   * @param string $sqlStatement
   */
  public function setSqlStatement($sqlStatement)
  {
    $this->sqlStatement = $sqlStatement;
  }
  /**
   * @return string
   */
  public function getSqlStatement()
  {
    return $this->sqlStatement;
  }
  /**
   * Optional. The name of an existing database user to connect to the database.
   * When `auto_iam_authn` is set to true, this field is ignored and the API
   * caller's IAM user is used.
   *
   * @param string $user
   */
  public function setUser($user)
  {
    $this->user = $user;
  }
  /**
   * @return string
   */
  public function getUser()
  {
    return $this->user;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ExecuteSqlReadOnlyPayload::class, 'Google_Service_SQLAdmin_ExecuteSqlReadOnlyPayload');
