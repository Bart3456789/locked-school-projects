using UnityEngine;
using UnityEngine.SceneManagement;

public class GameManager : MonoBehaviour
{
    public static GameManager Instance;

    public int killsNeeded = 25;
    public int currentKills = 0;
    public int lives = 3;

    void Awake()
    {
        Instance = this;
        DontDestroyOnLoad(gameObject);
    }

    public void EnemyKilled()
    {
        currentKills++;
        Debug.Log("Kills: " + currentKills + " / " + killsNeeded);

        if (currentKills >= killsNeeded)
            SceneManager.LoadScene("WinScene");
    }

    public void PlayerDied()
    {
        lives--;
        Debug.Log("Levens over: " + lives);

        if (lives <= 0)
        {
            lives = 3;
            currentKills = 0;
            SceneManager.LoadScene("DeathScene");
        }
        else
        {
            SceneManager.LoadScene("GameScene");
        }
    }
}