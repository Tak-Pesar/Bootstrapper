[Overview](../../README.md) / [Layers](../../layers.md) / Layer 231

# Layer 231

Compared with layer 230

* Date : 2026-10-17
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/91ed9dbf2004ed5531a94ecc4fe5751e008dc8ed/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 230](../../layer/230/README.md)
* Next : [Layer 232](../../layer/232/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/231/](https://tl.liveproto.dev/layer/231/)

## Methods `~1`

### Changed 1

```diff
- messages.acceptUrlAuth#67a3f0de flags:# write_allowed:flags.0?true share_phone_number:flags.3?true peer:flags.1?InputPeer msg_id:flags.1?int button_id:flags.1?int url:flags.2?string match_code:flags.4?string = UrlAuthResult;
+ messages.acceptUrlAuth#18dd4e92 flags:# write_allowed:flags.0?true share_phone_number:flags.3?true peer:flags.1?InputPeer msg_id:flags.1?int button_id:flags.1?int url:flags.2?string match_code:flags.4?string tonconnect_session:flags.5?InputTonConnectOauthSession = UrlAuthResult;
```

[`messages.acceptUrlAuth`](../../method/messages.acceptUrlAuth/README.md)

## Constructors `+1 ~1`

### Added 1

```diff
+ inputTonConnectOauthSession#629f66ce session_id:long challenge_answer:bytes body:bytes proof:WalletOwnershipProof = InputTonConnectOauthSession;
```

[`inputTonConnectOauthSession`](../../constructor/inputTonConnectOauthSession/README.md)

### Changed 1

```diff
- urlAuthResultRequest#3cd623ec flags:# request_write_access:flags.0?true request_phone_number:flags.1?true match_codes_first:flags.5?true is_app:flags.6?true bot:User domain:string browser:flags.2?string platform:flags.2?string ip:flags.2?string region:flags.2?string match_codes:flags.3?Vector<string> user_id_hint:flags.4?long verified_app_name:flags.7?string = UrlAuthResult;
+ urlAuthResultRequest#bdca6167 flags:# request_write_access:flags.0?true request_phone_number:flags.1?true match_codes_first:flags.5?true is_app:flags.6?true request_wallet:flags.8?true bot:User domain:string browser:flags.2?string platform:flags.2?string ip:flags.2?string region:flags.2?string match_codes:flags.3?Vector<string> user_id_hint:flags.4?long verified_app_name:flags.7?string tc_session_id:flags.9?long tc_client_id:flags.10?string = UrlAuthResult;
```

[`urlAuthResultRequest`](../../constructor/urlAuthResultRequest/README.md)

## Types `+1`

### Added 1

[`InputTonConnectOauthSession`](../../type/InputTonConnectOauthSession/README.md)
