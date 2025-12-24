<?php

require_once __DIR__ . '/../models/Medecin.php';
require_once __DIR__ . '/../models/Patient.php';

class AuthController {
    public function login() {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);
        $type = isset($input['userType']) ? $input['userType'] : null;
        if ($type) {
            $t = mb_strtolower($type, 'UTF-8');
            if (in_array($t, ['medecin','médecin','docteur','doctor'])) {
                $type = 'medecin';
            } elseif (in_array($t, ['patient'])) {
                $type = 'patient';
            }
        }
        $username = isset($input['username']) ? $input['username'] : null;
        if (!$type) {
            echo json_encode(['success' => false, 'error' => 'missing_fields']);
            return;
        }
        if ($type === 'medecin') {
            $password = isset($input['password']) ? $input['password'] : null;
            $username = is_string($username) ? trim($username) : $username;
            $password = is_string($password) ? trim($password) : $password;
            if (!$username || !$password) {
                echo json_encode(['success' => false, 'error' => 'missing_fields']);
                return;
            }
            $model = new Medecin();
            $record = $model->findByMatricule($username);
            if (!$record) {
                echo json_encode(['success' => false, 'error' => 'medecin_not_found']);
                return;
            }
            $stored = null;
            $pwdField = null;
            if (array_key_exists('mot_de_passe', $record)) {
                $stored = $record['mot_de_passe'];
                $pwdField = 'mot_de_passe';
            } elseif (array_key_exists('Mot_de_passe', $record)) {
                $stored = $record['Mot_de_passe'];
                $pwdField = 'Mot_de_passe';
            }
            $isHashed = is_string($stored) && preg_match('/^\$(2y|2a|2b|argon2id|argon2i)\$/', $stored);
            if ($isHashed) {
                $storedNorm = is_string($stored) ? rtrim($stored) : $stored;
                if (preg_match('/^\$2[aby]\$/', $storedNorm) && strlen($storedNorm) !== 60) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $updateField = $pwdField ?: 'mot_de_passe';
                    $model->updatePasswordByMatricule($username, $newHash, $updateField);
                    $record[$updateField] = $newHash;
                    $storedNorm = $newHash;
                }
                if (!password_verify($password, $storedNorm)) {
                    echo json_encode(['success' => false, 'error' => 'wrong_password']);
                    return;
                }
            } else {
                if ($stored !== null && $password === $stored) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $updateField = $pwdField ?: 'mot_de_passe';
                    $model->updatePasswordByMatricule($username, $newHash, $updateField);
                    $record[$updateField] = $newHash;
                } else {
                    echo json_encode(['success' => false, 'error' => 'wrong_password']);
                    return;
                }
            }
            if ($record) {
                echo json_encode([
                    'success' => true,
                    'role' => 'medecin',
                    'token' => base64_encode($record['id_Médecin'] . '|' . time()),
                    'name' => 'Dr. ' . $record['Nom'] . ' ' . $record['Prénom'],
                    'specialite' => $record['Spécialité'] ?? null
                ]);
                return;
            }
            echo json_encode(['success' => false, 'error' => 'invalid_credentials']);
            return;
        }
        // Patient login: par Nom et Email
        $patientModel = new Patient();
        $email = isset($input['email']) ? $input['email'] : null;
        $username = is_string($username) ? trim($username) : $username;
        $email = is_string($email) ? trim($email) : $email;
        if (!$username || !$email) {
            echo json_encode(['success' => false, 'error' => 'missing_fields']);
            return;
        }
        $patient = $patientModel->findByNameAndEmail($username, $email);
        if (!$patient) {
            $patient = $patientModel->findByEmail($email);
        }
        if ($patient) {
            echo json_encode([
                'success' => true,
                'role' => 'patient',
                'token' => base64_encode($patient['id_patient'] . '|' . time()),
                'name' => $patient['nom'] . ' ' . $patient['prenom']
            ]);
            return;
        }
        echo json_encode(['success' => false, 'error' => 'patient_not_found']);
    }
    
    public function signupPatient() {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            echo json_encode(['success' => false, 'error' => 'invalid_json']);
            return;
        }
        $required = ['nom','prenom','date_de_naissance','adresse','telephone','mail'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || $input[$field] === '') {
                echo json_encode(['success' => false, 'error' => 'missing_fields', 'field' => $field]);
                return;
            }
        }
        $patient = new Patient();
        $patient->setNom($input['nom']);
        $patient->setPrenom($input['prenom']);
        $patient->setDateDeNaissance($input['date_de_naissance']);
        $patient->setAdresse($input['adresse']);
        $patient->setTelephone($input['telephone']);
        $patient->setMail($input['mail']);
        $ok = $patient->createPatient();
        echo json_encode(['success' => (bool)$ok]);
    }
    
    public function resetMedecinPassword() {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);
        $matricule = isset($input['matricule']) ? trim($input['matricule']) : null;
        $newPassword = isset($input['newPassword']) ? trim($input['newPassword']) : null;
        if (!$matricule || !$newPassword) {
            echo json_encode(['success' => false, 'error' => 'missing_fields']);
            return;
        }
        $model = new Medecin();
        $record = $model->findByMatricule($matricule);
        if (!$record) {
            echo json_encode(['success' => false, 'error' => 'medecin_not_found']);
            return;
        }
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $field = array_key_exists('mot_de_passe', $record) ? 'mot_de_passe' : (array_key_exists('Mot_de_passe', $record) ? 'Mot_de_passe' : 'mot_de_passe');
        $ok = $model->updatePasswordByMatricule($matricule, $hash, $field);
        echo json_encode(['success' => (bool)$ok]);
    }
}

if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    $controller = new AuthController();
    if (isset($_GET['action']) && method_exists($controller, $_GET['action'])) {
        $controller->{$_GET['action']}();
    }
}
?>
