[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / urlAuthResultRequest

# urlAuthResultRequest

Details about the authorization request, for more info click here

```tl
urlAuthResultRequest#bdca6167 flags:# request_write_access:flags.0?true request_phone_number:flags.1?true match_codes_first:flags.5?true is_app:flags.6?true request_wallet:flags.8?true bot:User domain:string browser:flags.2?string platform:flags.2?string ip:flags.2?string region:flags.2?string match_codes:flags.3?Vector<string> user_id_hint:flags.4?long verified_app_name:flags.7?string tc_session_id:flags.9?long tc_client_id:flags.10?string = UrlAuthResult;
```

* ID : `#bdca6167`
* Schema : API , Layer 233
* Added : [Layer 100](../../layer/100/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/urlAuthResultRequest/](https://tl.liveproto.dev/constructor/urlAuthResultRequest/)
* Telegram docs : [core.telegram.org/constructor/urlAuthResultRequest](https://core.telegram.org/constructor/urlAuthResultRequest)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `request_write_access` | `true` | Flag `flags.0` | Whether the bot would like to send messages to the user |
| `request_phone_number` | `true` | Flag `flags.1` | The app/website is requesting the user's phone number; if the user consents, set share\_phone\_number when calling [messages.acceptUrlAuth](../../method/messages.acceptUrlAuth/README.md) |
| `match_codes_first` | `true` | Flag `flags.5` | Can only be set if match\_codes is also set; if set, clients must ask the user to select the matching code before showing the rest of the login confirmation UI, and must validate the selection with [messages.checkUrlAuthMatchCode](../../method/messages.checkUrlAuthMatchCode/README.md) before proceeding |
| `is_app` | `true` | Flag `flags.6` | Set if an OAuth request originated from an app rather than a website; when set, domain must be replaced in the confirmation prompt by verified\_app\_name (if present) or "Unverified App" |
| `request_wallet` | `true` | Flag `flags.8` |  |
| `bot` | [`User`](../../type/User/README.md) | Required | Username of a bot, which will be used for user authorization. If not specified, the current bot's username will be assumed. The url's domain must be the same as the domain linked with the bot. See Linking your domain to the bot for more details |
| `domain` | `string` | Required | The domain name of the website on which the user will log in |
| `browser` | `string` | Optional `flags.2` | The browser the user used to make the OAuth request |
| `platform` | `string` | Optional `flags.2` | The platform (operating system) of the user that made the OAuth request |
| `ip` | `string` | Optional `flags.2` | The IP address of the user making the OAuth request |
| `region` | `string` | Optional `flags.2` | The location of the user, inferred from the IP address |
| `match_codes` | `Vector<string>` | Optional `flags.3` | A list of emojis or codes, one of which is currently being shown on the login page of the website/app; the user must select the matching one and pass it to [messages.acceptUrlAuth](../../method/messages.acceptUrlAuth/README.md).match\_code |
| `user_id_hint` | `long` | Optional `flags.4` | May contain the ID of the account for which the login request was created; if it matches a logged-in account, clients should automatically switch to that account and re-invoke [messages.requestUrlAuth](../../method/messages.requestUrlAuth/README.md) before showing the prompt |
| `verified_app_name` | `string` | Optional `flags.7` | Can only be set if is\_app is set and the app is verified; must replace domain in the confirmation prompt when present |
| `tc_session_id` | `long` | Optional `flags.9` |  |
| `tc_client_id` | `string` | Optional `flags.10` |  |

## Type

[`UrlAuthResult`](../../type/UrlAuthResult/README.md)

Other constructors of this type : [`urlAuthResultAccepted`](../../constructor/urlAuthResultAccepted/README.md) , [`urlAuthResultDefault`](../../constructor/urlAuthResultDefault/README.md)

## Related

[`urlAuthResultAccepted`](../../constructor/urlAuthResultAccepted/README.md) , [`urlAuthResultDefault`](../../constructor/urlAuthResultDefault/README.md) , [`webViewResultUrl`](../../constructor/webViewResultUrl/README.md) , [`inlineButtonTypeUrlAuth`](../../constructor/inlineButtonTypeUrlAuth/README.md) , [`inputInlineButtonTypeUrlAuth`](../../constructor/inputInlineButtonTypeUrlAuth/README.md) , [`emojiURL`](../../constructor/emojiURL/README.md) , [`pollResults`](../../constructor/pollResults/README.md) , [`statsURL`](../../constructor/statsURL/README.md)

## Layer history

* [Layer 231](../../layer/231/README.md) : Changed
* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 223](../../layer/223/README.md) : Changed
* [Layer 222](../../layer/222/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Added
