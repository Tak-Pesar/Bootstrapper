[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputPrivacyRule

# InputPrivacyRule

Privacy rules indicate who can or can't do something and are specified by a [PrivacyRule](../../type/PrivacyRule/README.md), and its input counterpart InputPrivacyRule

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputPrivacyRule/](https://tl.liveproto.dev/type/InputPrivacyRule/)
* Telegram docs : [core.telegram.org/type/InputPrivacyRule](https://core.telegram.org/type/InputPrivacyRule)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputPrivacyValueAllowContacts`](../../constructor/inputPrivacyValueAllowContacts/README.md) | `#0d09e07b` | Allow only contacts |
| [`inputPrivacyValueAllowAll`](../../constructor/inputPrivacyValueAllowAll/README.md) | `#184b35ce` | Allow all users |
| [`inputPrivacyValueAllowUsers`](../../constructor/inputPrivacyValueAllowUsers/README.md) | `#131cc67f` | Allow only certain users |
| [`inputPrivacyValueDisallowContacts`](../../constructor/inputPrivacyValueDisallowContacts/README.md) | `#0ba52007` | Disallow only contacts |
| [`inputPrivacyValueDisallowAll`](../../constructor/inputPrivacyValueDisallowAll/README.md) | `#d66b66c9` | Disallow all |
| [`inputPrivacyValueDisallowUsers`](../../constructor/inputPrivacyValueDisallowUsers/README.md) | `#90110467` | Disallow only certain users |
| [`inputPrivacyValueAllowChatParticipants`](../../constructor/inputPrivacyValueAllowChatParticipants/README.md) | `#840649cf` | Allow only participants of certain chats |
| [`inputPrivacyValueDisallowChatParticipants`](../../constructor/inputPrivacyValueDisallowChatParticipants/README.md) | `#e94f0f86` | Disallow only participants of certain chats |
| [`inputPrivacyValueAllowCloseFriends`](../../constructor/inputPrivacyValueAllowCloseFriends/README.md) | `#2f453e49` | Allow only close friends |
| [`inputPrivacyValueAllowPremium`](../../constructor/inputPrivacyValueAllowPremium/README.md) | `#77cdc9f1` | Allow only users with a Premium subscription , currently only usable for inputPrivacyKeyChatInvite |
| [`inputPrivacyValueAllowBots`](../../constructor/inputPrivacyValueAllowBots/README.md) | `#5a4fcce5` | Allow bots and mini apps |
| [`inputPrivacyValueDisallowBots`](../../constructor/inputPrivacyValueDisallowBots/README.md) | `#c4e57915` | Disallow bots and mini apps |

## Signature

```tl
inputPrivacyValueAllowContacts#d09e07b = InputPrivacyRule;
inputPrivacyValueAllowAll#184b35ce = InputPrivacyRule;
inputPrivacyValueAllowUsers#131cc67f users:Vector<InputUser> = InputPrivacyRule;
inputPrivacyValueDisallowContacts#ba52007 = InputPrivacyRule;
inputPrivacyValueDisallowAll#d66b66c9 = InputPrivacyRule;
inputPrivacyValueDisallowUsers#90110467 users:Vector<InputUser> = InputPrivacyRule;
inputPrivacyValueAllowChatParticipants#840649cf chats:Vector<long> = InputPrivacyRule;
inputPrivacyValueDisallowChatParticipants#e94f0f86 chats:Vector<long> = InputPrivacyRule;
inputPrivacyValueAllowCloseFriends#2f453e49 = InputPrivacyRule;
inputPrivacyValueAllowPremium#77cdc9f1 = InputPrivacyRule;
inputPrivacyValueAllowBots#5a4fcce5 = InputPrivacyRule;
inputPrivacyValueDisallowBots#c4e57915 = InputPrivacyRule;
```

## Used by

### Accepted by 4

[`account.setPrivacy`](../../method/account.setPrivacy/README.md) , [`stories.editStory`](../../method/stories.editStory/README.md) , [`stories.sendStory`](../../method/stories.sendStory/README.md) , [`stories.startLive`](../../method/stories.startLive/README.md)

## Layer history

* [Layer 19](../../layer/19/README.md) : Added
