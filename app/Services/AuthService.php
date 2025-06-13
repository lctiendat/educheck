<?php

namespace App\Services;

use App\Enums\LetterScoreEnum;
use App\Enums\PlatformEnum;
use App\Enums\RankEnum;
use App\Enums\RoleEnum;
use App\Http\Requests\Auth\RefreshTokenRequest;
use App\Http\Resources\Auth\LoginResource;
use App\Http\Resources\Classes\ClassesResource;
use App\Http\Resources\User\UserResource;
use App\Repositories\ScoreRepository;
use App\Repositories\SemesterRepository;
use App\Repositories\UserRepository;
use Carbon\Carbon;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class AuthService extends BaseService
{
    protected $repository;
    protected $semesterRepository;

    public function __construct(UserRepository $repository, SemesterRepository $semesterRepository)
    {
        $this->repository = $repository;
        $this->semesterRepository = $semesterRepository;
    }

    /**
     * Summary of login
     * @param mixed $request
     * @throws \Symfony\Component\HttpKernel\Exception\BadRequestHttpException
     * @return LoginResource
     */
    public function login($request)
    {
        $credentials = $request->only('email', 'password');
        $user = $this->repository->findBy('email', $credentials['email']);
        if (!$user || !password_verify($credentials['password'], $user->password)) {
            throw new BadRequestHttpException(INVALID_CREDENTIALS_MESSAGE);
        }
        if (
            ($user->role === RoleEnum::STUDENT && $request->platform != PlatformEnum::MOBILE->value) ||
            ($user->role === RoleEnum::TEACHER && $request->platform != PlatformEnum::WEB->value) ||
            ($user->role === RoleEnum::ADMIN && $request->platform != PlatformEnum::WEB->value)
        ) {
            throw new BadRequestHttpException(FORBIDDEN_MESSAGE);
        }

        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;
        $lastToken = $user->tokens()->first();
        $lastToken->update([
            'expires_at' => Carbon::now()->addSeconds(intval(config('app.token.access_token_expire'))),
        ]);
        $refreshToken = hash('sha256', Str::random(64));
        $user->update([
            'refresh_token' => $refreshToken,
            'refresh_token_expires_at' => Carbon::now()->addSeconds(intval(config('app.token.refresh_token_expire'))),
        ]);
        $data = new LoginResource([
            'user' => $user,
            'access_token' => $token,
            'refresh_token' => $refreshToken,
        ]);
        return $data;
    }

    /**
     * Summary of refreshToken
     * @param mixed $request
     * @throws \Illuminate\Auth\AuthenticationException
     * @return LoginResource
     */
    public function refreshToken($request)
    {
        $user = $this->repository->findBy('refresh_token', $request->refresh_token);
        if (!$user) {
            throw new AuthenticationException(UNAUTHORIZED_MESSAGE);
        }
        if ($user->refresh_token_expires_at && $user->refresh_token_expires_at < Carbon::now()) {
            throw new AuthenticationException(TOKEN_EXPIRED_MESSAGE);
        }
        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;
        $lastToken = $user->tokens()->first();
        $lastToken->update([
            'expires_at' => Carbon::now()->addSeconds(intval(config('app.token.access_token_expire'))),
        ]);
        $data = new LoginResource([
            'user' => $user,
            'access_token' => $token,
            'refresh_token' => $user->refresh_token
        ]);
        return $data;
    }

    /**
     * Summary of logout
     * @param mixed $request
     * @return array
     */
    public function logout($request)
    {
        $user = $request->user();
        $user->update([
            'refresh_token' => null,
            'refresh_token_expires_at' => null,
        ]);
        $user->tokens()->delete();
        $data = [];
        return $data;
    }

    /**
     * Summary of changePassword
     * @param mixed $request
     * @throws \Symfony\Component\HttpKernel\Exception\BadRequestHttpException
     * @return UserResource
     */
    public function changePassword($request)
    {
        $user = $request->user();
        $currentPassword = $request->current_password;
        if (!Hash::check($currentPassword, $user->password)) {
            throw new BadRequestHttpException(CURRENT_PASSWORD_INVALID_MESSAGE);
        }
        $newPassword = $request->new_password;
        if ($newPassword !== $request->new_password_confirmation) {
            throw new BadRequestHttpException(PASSWORD_MISMATCH_MESSAGE);
        }
        $user->update(['password' => Hash::make($newPassword)]);
        $data = new UserResource($user);
        return $data;
    }

    /**
     * Summary of getTranscripts
     * @param mixed $data
     * @return array|array{gpa_10: float|int, gpa_4: float|int, rank: RankEnum, semesters: array, total_credits: float|int|array{gpa_10: float|int, gpa_4: float|int, rank: RankEnum, semesters: array, total_credits: int}}
     */
    public function getTranscripts($data)
    {
        $user = $data->user();
        $student = $user?->student;
        $semesters = $this->semesterRepository->getSemesterByStudent($student);
        $totalCredits = 0;
        $totalPoints4 = 0;
        $totalPoints10 = 0;
        $result = [];

        if (empty($semesters->toArray())) {
            return $result;
        }

        foreach ($semesters as $semester) {
            $semesterCredits = 0;
            $semesterPoints4 = 0;
            $semesterPoints10 = 0;
            $semesterData = [
                'semester_name' => $semester->name,
                'start_date' => $semester->start_date,
                'end_date' => $semester->end_date,
                'subjects' => [],
            ];

            foreach ($semester->subjectOffers as $offer) {
                $score = $offer->scores;
                $subject = $offer->subject;
                $credit = $subject->credit ?? 0;

                $average4 = null;
                $average10 = null;
                $letterScore = null;
                if(empty($score->toArray()) || !$score) {
                    return $result;
                }

                $score = $score->first();

                if ($score) {
                    $average4 = $score->average4;
                    $average10 = $score->average10;
                    $letterScore = $score->letter_score;
                }

                if ($score && $credit > 0) {
                    $semesterCredits += $credit;
                    $semesterPoints4 += $average4 * $credit;
                    $semesterPoints10 += $average10 * $credit;

                    $totalCredits += $credit;
                    $totalPoints4 += $average4 * $credit;
                    $totalPoints10 += $average10 * $credit;
                }

                $semesterData['subjects'][] = [
                    'subject_name' => $subject->name,
                    'credit' => $credit,
                    'attendance' => $score->attendance_score ?? null,
                    'checkpoint' => $score->checkpoint ?? null,
                    'final_exam' => $score->final_exam ?? null,
                    'average10' => $average10,
                    'average4' => $average4,
                    'letter_score' => $letterScore,
                ];
            }

            $semesterData['total_credit'] = $semesterCredits;
            $semesterData['gpa_4'] = $semesterCredits > 0 ? round($semesterPoints4 / $semesterCredits, 2) : 0;

            $result[] = $semesterData;
        }

        $data = [
            'total_credits' => $totalCredits,
            'gpa_4' => $totalCredits > 0 ? round($totalPoints4 / $totalCredits, 2) : 0,
            'gpa_10' => $totalCredits > 0 ? round($totalPoints10 / $totalCredits, 2) : 0,
            'rank' => RankEnum::getRankByScore($totalPoints4 / $totalCredits),
            'semesters' => $result,
            'class' => new ClassesResource($student->classes)
        ];
        return $data;
    }
}
