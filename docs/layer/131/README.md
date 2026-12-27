[Overview](../../README.md) / [Layers](../../layers.md) / Layer 131

# Layer 131

Compared with layer 130

* Date : 2021-07-13
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/5e2cdde2c8cd377063d051a24f5be649e4343b16/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 130](../../layer/130/README.md)
* Next : [Layer 132](../../layer/132/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/131/](https://tl.liveproto.dev/layer/131/)

## Methods `+3 ~1`

### Added 3

```diff
+ account.declinePasswordReset#4c9409f6 = Bool;
+ account.resetPassword#9308ce1b = account.ResetPasswordResult;
+ auth.checkRecoveryPassword#d36bf79 code:string = Bool;
```

[`account.declinePasswordReset`](../../method/account.declinePasswordReset/README.md) , [`account.resetPassword`](../../method/account.resetPassword/README.md) , [`auth.checkRecoveryPassword`](../../method/auth.checkRecoveryPassword/README.md)

### Changed 1

```diff
- auth.recoverPassword#4ea56e92 code:string = auth.Authorization;
+ auth.recoverPassword#37096c70 flags:# code:string new_settings:flags.0?account.PasswordInputSettings = auth.Authorization;
```

[`auth.recoverPassword`](../../method/auth.recoverPassword/README.md)

## Constructors `+4 ~3`

### Added 4

```diff
+ account.resetPasswordFailedWait#e3779861 retry_date:int = account.ResetPasswordResult;
+ account.resetPasswordOk#e926d63e = account.ResetPasswordResult;
+ account.resetPasswordRequestedWait#e9effc7d until_date:int = account.ResetPasswordResult;
+ updateBotCommands#cf7e0873 peer:Peer bot_id:int commands:Vector<BotCommand> = Update;
```

[`account.resetPasswordFailedWait`](../../constructor/account.resetPasswordFailedWait/README.md) , [`account.resetPasswordOk`](../../constructor/account.resetPasswordOk/README.md) , [`account.resetPasswordRequestedWait`](../../constructor/account.resetPasswordRequestedWait/README.md) , [`updateBotCommands`](../../constructor/updateBotCommands/README.md)

### Changed 3

```diff
- account.password#ad2641f8 flags:# has_recovery:flags.0?true has_secure_values:flags.1?true has_password:flags.2?true current_algo:flags.2?PasswordKdfAlgo srp_B:flags.2?bytes srp_id:flags.2?long hint:flags.3?string email_unconfirmed_pattern:flags.4?string new_algo:PasswordKdfAlgo new_secure_algo:SecurePasswordKdfAlgo secure_random:bytes = account.Password;
+ account.password#185b184f flags:# has_recovery:flags.0?true has_secure_values:flags.1?true has_password:flags.2?true current_algo:flags.2?PasswordKdfAlgo srp_B:flags.2?bytes srp_id:flags.2?long hint:flags.3?string email_unconfirmed_pattern:flags.4?string new_algo:PasswordKdfAlgo new_secure_algo:SecurePasswordKdfAlgo secure_random:bytes pending_reset_date:flags.5?int = account.Password;
- groupCall#653dbaad flags:# join_muted:flags.1?true can_change_join_muted:flags.2?true join_date_asc:flags.6?true schedule_start_subscribed:flags.8?true can_start_video:flags.9?true id:long access_hash:long participants_count:int title:flags.3?string stream_dc_id:flags.4?int record_start_date:flags.5?int schedule_date:flags.7?int version:int = GroupCall;
+ groupCall#d597650c flags:# join_muted:flags.1?true can_change_join_muted:flags.2?true join_date_asc:flags.6?true schedule_start_subscribed:flags.8?true can_start_video:flags.9?true id:long access_hash:long participants_count:int title:flags.3?string stream_dc_id:flags.4?int record_start_date:flags.5?int schedule_date:flags.7?int unmuted_video_count:flags.10?int unmuted_video_limit:int version:int = GroupCall;
- groupCallParticipantVideo#78e41663 flags:# paused:flags.0?true endpoint:string source_groups:Vector<GroupCallParticipantVideoSourceGroup> = GroupCallParticipantVideo;
+ groupCallParticipantVideo#67753ac8 flags:# paused:flags.0?true endpoint:string source_groups:Vector<GroupCallParticipantVideoSourceGroup> audio_source:flags.1?int = GroupCallParticipantVideo;
```

[`account.password`](../../constructor/account.password/README.md) , [`groupCall`](../../constructor/groupCall/README.md) , [`groupCallParticipantVideo`](../../constructor/groupCallParticipantVideo/README.md)

## Types `+1`

### Added 1

[`account.ResetPasswordResult`](../../type/account.ResetPasswordResult/README.md)
