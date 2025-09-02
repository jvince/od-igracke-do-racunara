using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Windows;
using System.Windows.Controls;
using System.Windows.Data;
using System.Windows.Documents;
using System.Windows.Input;
using System.Windows.Media;
using System.Windows.Media.Animation;
using System.Windows.Media.Imaging;
using System.Windows.Navigation;
using System.Windows.Shapes;

namespace OdIgrackeDoRacunara
{
    /// <summary>
    /// Interaction logic for ContentSmesneStrane.xaml
    /// </summary>
    public partial class ContentSmesneStrane : Page
    {
        // Lista viceva
        private List<string> lstJokes = new List<string>();
        private int currentJoke;
        public string Joke
        {
            get
            {
                Random rnd = new Random();
                int rndNum = rnd.Next(lstJokes.Count);
                currentJoke = rndNum;

                return lstJokes[rndNum];
            }
        }

        public ContentSmesneStrane()
        {
            InitializeComponent();
            FillJokesList(lstJokes);
        }

        private void Page_Loaded(object sender, RoutedEventArgs e)
        {
            tbJokes.Text = this.Joke;
            if (currentJoke == 0)
                buttonPrev.Visibility = System.Windows.Visibility.Hidden;
            else buttonPrev.Visibility = System.Windows.Visibility.Visible;

            if (currentJoke == lstJokes.Count - 1)
                buttonNext.Visibility = System.Windows.Visibility.Hidden;
            else buttonNext.Visibility = System.Windows.Visibility.Visible;
        }

        private void ButtonBack_Click(object sender, RoutedEventArgs e)
        {
            NavigationService nav = NavigationService.GetNavigationService(this);
            nav.Navigate(new Uri("ContentMenu.xaml", UriKind.Relative));
        }

        private void FillJokesList(IList<string> list)
        {
            list.Add("Šetaju dve nule ulicom i ugledaju osmicu.\nKaže jedna: -Vidi ove što se utegla...");
            list.Add("Idu dva kalkulatora ulicom.\nJednog pregazi auto, kaže ovaj drugu: -Ne računaj na mene...");
            list.Add("Plivaju minus i plus u moru.\nMinus počne tonuti vičući: -Upomoć, upomoć !!!\nNa to će plus: -Ko ti je kriv kada si sav negativan.");
            list.Add("Koliko ljudi stane u tramvaj? n + 1.....");
            list.Add("Koja je razlika između matematičara s doktoratom i pizze?\nPizza može prehraniti četveročlanu porodicu.");
            list.Add("Koliko je matematičara potrebno da bi promenilo sijalicu?\nNijedan.\nTo je ostavljeno čitateljima za vežbu!");
            list.Add("Koliko je matematičara potrebno da bi promenilo sijalicu?\nNijedan.\nMatematičar ne zna da promeni sijalicu,\nali može dokazati da se to može učiniti.");
            list.Add("Idu dva frajera balonom i sruše se u šumi.\nNaiđe jedan tip i pitaju ga gde su.\nOn im kaže da su u balonu.\nNa to će prvi: -Ovaj tip je sigurno matematičar.\nDrugi pita: -Zašto?\n-Pa zato jer nam je rekao potpuno tačan odgovor,\nali u ovom trenutku potpuno beskoristan.");
            list.Add("Učiteljica Ivici: -Ivice koliko je 8+8?\nIvica: -Ne znam!\nUčiteljica: -Pogledaj, ako u jednoj ruci imam 8 jabuka,\n\t a u drugoj isto 8, što onda imam?\nIvica: -Velike ruke učiteljice!!");
            list.Add("Šetaju Ivica i Perica po gradu i sretnu svog nastavnika matematike.\n-Dobar dan, pozdravi učitelj.\nIvica kaže: -Dobar dan\", a Perica: -Dobro veče.\nProđe nastavnik, a Ivica pita Pericu zašto je pozdravio sa:\n-Dobro veče.\n A Perica: -Pa svaki put kad ga vidim padne mi mrak na oči.");
            list.Add("Napiše učitelj na tabli \"2:2\" i pita: - Koji je rezultat?\nPerica digne ruku i odgovori: - Pa nerešen, učitelju!");
            list.Add("Došao Perica kući i kaže baki:\n-Bako, dobio sam jedan iz matematike.\n-Ispravit ćeš ti to!\n-Ali bako, ne mogu, napisano je hemijskom!");
        }

        private void ButtonRefresh_Click(object sender, RoutedEventArgs e)
        {
            tbJokes.Text = this.Joke;
            if (currentJoke == 0)
                buttonPrev.Visibility = System.Windows.Visibility.Hidden;
            else buttonPrev.Visibility = System.Windows.Visibility.Visible;

            if (currentJoke == lstJokes.Count - 1)
                buttonNext.Visibility = System.Windows.Visibility.Hidden;
            else buttonNext.Visibility = System.Windows.Visibility.Visible;
        }

        private void ButtonArrowLeft_Click(object sender, RoutedEventArgs e)
        {
            if (currentJoke > 0)
            {
                tbJokes.Text = lstJokes[--currentJoke];
                if (buttonNext.Visibility == System.Windows.Visibility.Hidden)
                {
                    buttonNext.Visibility = System.Windows.Visibility.Visible;
                }
            }
            
            if (currentJoke == 0)
            {
                buttonPrev.Visibility = System.Windows.Visibility.Hidden;
            }
        }

        private void ButtonArrowRight_Click(object sender, RoutedEventArgs e)
        {
            if (currentJoke < lstJokes.Count)
            {
                if (currentJoke != lstJokes.Count-1)
                    tbJokes.Text = lstJokes[++currentJoke];

                if (buttonPrev.Visibility == System.Windows.Visibility.Hidden)
                {
                    buttonPrev.Visibility = System.Windows.Visibility.Visible;
                }
            }

            if (currentJoke == lstJokes.Count - 1)
            {
                buttonNext.Visibility = System.Windows.Visibility.Hidden;
            }
        }

        private void InfoButton_Click(object sender, RoutedEventArgs e)
        {
            HelpWindowSmesneStrane wnd = new HelpWindowSmesneStrane();
            wnd.ShowDialog();
        }
    }
}
